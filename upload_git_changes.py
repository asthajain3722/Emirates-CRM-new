import os
import subprocess
import argparse
from ftplib import FTP

# === CONFIGURATION ===

# FTP_HOST = "145.79.209.178"
# FTP_USER = "u140131513.emicrm"
# FTP_PASS = "@E12de%pass1"
# === Base Paths ===

FTP_HOST = " ftp://145.79.209.178"
FTP_USER = "u140131513.emicrm"
FTP_PASS = "Emi@pass1"

LOCAL_BASE_PATH = os.getcwd()
FTP_BASE_PATH = '/'  # Assumes you land at root after FTP login

def get_unpushed_commits(last_n=None):
    """Get list of unpushed commits in chronological order (oldest first).

    If `last_n` is provided, return the last N commits from HEAD (oldest first)
    and skip the unpushed-vs-origin check.
    """
    try:
        if last_n is not None:
            # Get last N commits from HEAD in chronological order
            result = subprocess.run(
                ['git', 'rev-list', '--reverse', f'--max-count={int(last_n)}', 'HEAD'],
                stdout=subprocess.PIPE,
                text=True,
                check=True
            )
            commits = result.stdout.strip().split('\n')
            return [c for c in commits if c]

        # Default behavior: get current branch and unpushed commits relative to origin
        branch_result = subprocess.run(
            ['git', 'rev-parse', '--abbrev-ref', 'HEAD'],
            stdout=subprocess.PIPE,
            text=True,
            check=True
        )
        current_branch = branch_result.stdout.strip()

        result = subprocess.run(
            ['git', 'rev-list', '--reverse', f'origin/{current_branch}..HEAD'],
            stdout=subprocess.PIPE,
            text=True,
            check=True
        )

        commits = result.stdout.strip().split('\n')
        return [c for c in commits if c]

    except subprocess.CalledProcessError as e:
        print(f"⚠️ Error getting commits: {e}")
        if last_n is None:
            print("📝 This might mean there's no remote tracking branch or no unpushed commits.")
        return []


def get_files_from_commits(commits):
    """Get all unique files changed across multiple commits, maintaining order."""
    all_files = []
    seen_files = set()

    for commit in commits:
        try:
            result = subprocess.run(
                ['git', 'diff-tree', '--no-commit-id', '--name-only', '-r', commit],
                stdout=subprocess.PIPE,
                text=True,
                check=True
            )

            # Get commit info for logging
            commit_info = subprocess.run(
                ['git', 'log', '--format=%h %s', '-n', '1', commit],
                stdout=subprocess.PIPE,
                text=True,
                check=True
            )

            files = result.stdout.strip().split('\n')
            commit_files = []

            for f in files:
                if f and os.path.isfile(os.path.join(LOCAL_BASE_PATH, f)):
                    commit_files.append(f)
                    if f not in seen_files:
                        all_files.append(f)
                        seen_files.add(f)

            if commit_files:
                print(
                    f"📝 Commit {commit_info.stdout.strip()}: {len(commit_files)} files")

        except subprocess.CalledProcessError as e:
            print(f"⚠️ Error processing commit {commit}: {e}")

    return all_files


def get_changed_files(last_n=None):
    """Get list of files changed in unpushed commits (oldest first).

    If `last_n` is provided, use the last N commits instead of unpushed commits.
    """
    if last_n is not None:
        print(f"🔍 Using last {last_n} commits (skipping unpushed check)...")
    else:
        print("🔍 Getting unpushed commits...")

    commits = get_unpushed_commits(last_n=last_n)

    if not commits:
        print("✅ No commits found for the requested criteria.")
        return []

    print(f"📦 Found {len(commits)} commit(s)")
    print("📝 Processing commits in chronological order (oldest first)...")

    return get_files_from_commits(commits)


def connect_and_list_ftp():
    """Connect to FTP and show current path and files."""
    ftp = FTP(FTP_HOST)
    ftp.login(FTP_USER, FTP_PASS)

    ftp.cwd(FTP_BASE_PATH)
    print(f"📁 FTP current directory: {ftp.pwd()}")
    print("📄 Listing contents:")
    ftp.retrlines('LIST')

    ftp.quit()


def upload_files(files):
    """Upload given files to corresponding paths on FTP."""
    if not files:
        print("✅ No files to upload.")
        return

    ftp = FTP(FTP_HOST)
    ftp.login(FTP_USER, FTP_PASS)

    print(f"\n🚀 Starting upload of {len(files)} files...")

    for i, file in enumerate(files, 1):
        local_path = os.path.join(LOCAL_BASE_PATH, file)

        # Handle Windows path separators
        remote_dir = os.path.dirname(file).replace("\\", "/")

        # Navigate to root first
        ftp.cwd("/")

        # Create and navigate to the target directory
        if remote_dir:
            for part in remote_dir.split("/"):
                if not part:
                    continue

                try:
                    # Try to change to the directory
                    ftp.cwd(part)
                except:
                    # Directory doesn't exist, create it
                    try:
                        ftp.mkd(part)
                        ftp.cwd(part)
                        print(f"📁 Created directory: {part}")
                    except Exception as e:
                        print(
                            f"⚠️ Failed to create/access directory '{part}': {e}")
                        continue

        # Upload the file
        try:
            with open(local_path, "rb") as f:
                filename = os.path.basename(file)
                print(
                    f"⬆️ [{i}/{len(files)}] Uploading {file} → {ftp.pwd()}/{filename}")
                ftp.storbinary(f"STOR {filename}", f)
        except Exception as e:
            print(f"❌ Failed to upload {file}: {e}")

    ftp.quit()
    print("✅ Upload completed!")


def show_git_status():
    """Show current git status for context."""
    try:
        print("📊 Git Status:")
        subprocess.run(['git', 'status', '--porcelain', '-b'], check=True)
        print()
    except subprocess.CalledProcessError:
        print("⚠️ Could not get git status")


if __name__ == "__main__":
    parser = argparse.ArgumentParser(description="Upload files from unpushed or recent commits to FTP")
    parser.add_argument('-n', '--last', type=int, help='Use last N commits instead of unpushed commits')
    args = parser.parse_args()

    print("🔍 Checking FTP root directory...")
    connect_and_list_ftp()

    print("\n" + "="*50)
    show_git_status()

    if args.last:
        print(f"📝 Getting files from the last {args.last} commits...")
    else:
        print("📝 Getting files from all unpushed commits...")

    files = get_changed_files(last_n=args.last)

    if not files:
        print("✅ No files to upload from unpushed commits.")
    else:
        print(f"\n📦 Total unique files to upload: {len(files)}")
        print("Files:")
        for i, f in enumerate(files, 1):
            print(f"  {i}. {f}")

        print(f"\n🚀 Proceeding with upload...")
        upload_files(files)
