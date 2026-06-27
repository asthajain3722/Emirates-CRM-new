<?php 
    
    //database connection
    $conn = mysqli_connect("localhost","u185161030_inv_backup","@I12cm%pass","u185161030_inv_backup");
    
    // Check connection
    if (mysqli_connect_errno()) {
      echo "Failed to connect to MySQL: " . mysqli_connect_error();
      exit();
    }
    
    $hubVerifyToken = '09d64cfb47d18b5089a6ab4e309f084f';
    $accessToken = '';
    
    // Verify the webhook
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['hub_challenge']) && isset($_GET['hub_verify_token']) && $_GET['hub_verify_token'] === $hubVerifyToken) {
        echo $_GET['hub_challenge'];
        exit;
    }
    
    // Handle the webhook event
    $requestData = file_get_contents('php://input');
    file_put_contents("response.txt", $requestData);
    $requestData = json_decode($requestData, true);
    
    if (!empty($requestData['entry'])) {
        
        foreach($requestData['entry'] as $entry) {
            $changes = $entry['changes'];
            foreach ($changes as $change) {
                $field = $change['field'];
                $value = $change['value'];
                
                if($value['statuses'][0]['id'] != "")
                {
                    $id     = $value['statuses'][0]['id'];
                    $status = $value['statuses'][0]['status'];
                    
                    if($status == "delivered")
                    {
                        //hit update query for that message.
                        $sql = "UPDATE tblwhatsapp_chats SET is_delivered='1' WHERE wamid='".$id."'";
                        if (mysqli_query($conn, $sql)) {
                            $message = "Status Updated.";
                            file_put_contents("response.txt", $message);
                        } else {
                            $message = "Error: " . $sql . "<br>" . mysqli_error($conn);
                            file_put_contents("response.txt", $message);
                        }
                        
                    }
                    elseif($status == "read")
                    {
                        //hit update query for that message.
                        $sql = "UPDATE tblwhatsapp_chats SET is_read='1' WHERE wamid='".$id."'";
                        if (mysqli_query($conn, $sql)) {
                            $message = "Status Updated.";
                            file_put_contents("response.txt", $message);
                        } else {
                            $message = "Error: " . $sql . "<br>" . mysqli_error($conn);
                            file_put_contents("response.txt", $message);
                        }
                    }
                }
                else{
                    
                    // Handle the event based on the field and value
                    $type = $value['messages'][0]['type'];
                    if($type == "text")
                    {
                        $sql = "INSERT INTO tblwhatsapp_chats (waba_id, ph_id, wa_type,profile_name,wa_number,wamid,timestamp,mess_type,text_message,re_mess_id,re_emoji,media_caption,media_mime_type,media_hash,media_id,media_url,loc_name,loc_add,loc_lat,loc_long,loc_url)
                                VALUES ('".$entry['id']."','".$value['metadata']['phone_number_id']."','I','".$value['contacts'][0]['profile']['name']."','".$value['messages'][0]['from']."','".$value['messages'][0]['id']."','".date('Y-m-d H:i:s', strtotime('+4 hours',$value['messages'][0]['timestamp']))."','".$type."','".$value['messages'][0]['text']['body']."','','','','','','','','','','','','')";
                                
                        if (mysqli_query($conn, $sql)) {
                            $message = "New record created successfully";
                            file_put_contents("response.txt", $message);
                        } else {
                            $message = "Error: " . $sql . "<br>" . mysqli_error($conn);
                            file_put_contents("response.txt", $message);
                        }
                    }
                    elseif($type == "reaction")
                    {
                        $sql = "INSERT INTO tblwhatsapp_chats (waba_id, ph_id, wa_type,profile_name,wa_number,wamid,timestamp,mess_type,text_message,re_mess_id,re_emoji,media_caption,media_mime_type,media_hash,media_id,media_url,loc_name,loc_add,loc_lat,loc_long,loc_url)
                                VALUES ('".$entry['id']."','".$value['metadata']['phone_number_id']."','I','".$value['contacts'][0]['profile']['name']."','".$value['messages'][0]['from']."','".$value['messages'][0]['id']."','".date('Y-m-d H:i:s', strtotime('+4 hours',$value['messages'][0]['timestamp']))."','".$type."','','".$value['messages'][0]['reaction']['message_id']."','".$value['messages'][0]['reaction']['emoji']."','','','','','','','','','','')";
                                
                        if (mysqli_query($conn, $sql)) {
                            $message = "New record created successfully";
                            file_put_contents("response.txt", $message);
                        } else {
                            $message = "Error: " . $sql . "<br>" . mysqli_error($conn);
                            file_put_contents("response.txt", $message);
                        }
                    }
                    elseif($type == "image")
                    {
                        // need to hit the api to handle the media files.
                        $url = "https://graph.facebook.com/v18.0/".$value['messages'][0]['image']['id']."/";
    
                        $curl = curl_init($url);
                        curl_setopt($curl, CURLOPT_URL, $url);
                        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                        
                        $headers = array(
                           "Authorization: Bearer EAAPlT7uHpmkBO5iAlx58LpC8hRJ4ZBOvpxXiN7lNkZBzmTuD7oSAvYZCScghFc8kmBF4jJyW75ugv1vrfShIGAuPECk8dAvrGBzMJvDnIYBOgiWsTvaz9UejhwQVhCQECCA3piyBpDugsMf49AFCwe76w3kaNaz7grf2fxFFUl986EIZC4paH6kZC2ZBH5S61PobxkkMP14hSj57ZAB",
                        );
                        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
                        //for debug only!
                        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                        
                        $resp = curl_exec($curl);
                        $resp = json_decode($resp, true);
                        curl_close($curl);
                        
                        // get the image and store it in local system.
                        $ext_array = explode('/',$value['messages'][0]['image']['mime_type']);
                        $ext = $ext_array[1];
                        $fp = fopen ('../wb_images/'.$value['messages'][0]['image']['id'].'.'.$ext, 'w+');              // open file handle
                        $ch = curl_init($resp['url']);
                        $headers = array(
                           "Authorization: Bearer EAAPlT7uHpmkBO5iAlx58LpC8hRJ4ZBOvpxXiN7lNkZBzmTuD7oSAvYZCScghFc8kmBF4jJyW75ugv1vrfShIGAuPECk8dAvrGBzMJvDnIYBOgiWsTvaz9UejhwQVhCQECCA3piyBpDugsMf49AFCwe76w3kaNaz7grf2fxFFUl986EIZC4paH6kZC2ZBH5S61PobxkkMP14hSj57ZAB",
                        );
                        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        curl_setopt($ch, CURLOPT_FILE, $fp);
                        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
                        curl_setopt($ch, CURLOPT_TIMEOUT, 1000);
                        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
                        curl_setopt($ch, CURLOPT_VERBOSE, true);
                        curl_exec($ch);
                        curl_close($ch);
                        fclose($fp);
                        
                        $image_size = getimagesize('../wb_images/'.$value['messages'][0]['image']['id'].'.'.$ext);
                        
                        $sql = "INSERT INTO tblwhatsapp_chats (waba_id, ph_id, wa_type,profile_name,wa_number,wamid,timestamp,mess_type,text_message,re_mess_id,re_emoji,media_caption,media_mime_type,media_hash,media_id,media_url,img_width,img_height,loc_name,loc_add,loc_lat,loc_long,loc_url)
                                VALUES ('".$entry['id']."','".$value['metadata']['phone_number_id']."','I','".$value['contacts'][0]['profile']['name']."','".$value['messages'][0]['from']."','".$value['messages'][0]['id']."','".date('Y-m-d H:i:s', strtotime('+4 hours',$value['messages'][0]['timestamp']))."','".$type."','','','','".$value['messages'][0]['image']['caption']."','".$value['messages'][0]['image']['mime_type']."','".$value['messages'][0]['image']['sha256']."','".$value['messages'][0]['image']['id']."','".$value['messages'][0]['image']['id'].'.'.$ext."','".$image_size[0]."','".$image_size[1]."','','','','','')";
                                
                        if (mysqli_query($conn, $sql)) {
                            $message = "New record created successfully";
                            file_put_contents("response.txt", $message);
                        } else {
                            $message = "Error: " . $sql . "<br>" . mysqli_error($conn);
                            file_put_contents("response.txt", $message);
                        }
                    }
                    elseif($type == "document")
                    {
                        // need to hit the api to handle the media files.
                        $url = "https://graph.facebook.com/v18.0/".$value['messages'][0]['document']['id']."/";
    
                        $curl = curl_init($url);
                        curl_setopt($curl, CURLOPT_URL, $url);
                        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                        
                        $headers = array(
                           "Authorization: Bearer EAAPlT7uHpmkBO5iAlx58LpC8hRJ4ZBOvpxXiN7lNkZBzmTuD7oSAvYZCScghFc8kmBF4jJyW75ugv1vrfShIGAuPECk8dAvrGBzMJvDnIYBOgiWsTvaz9UejhwQVhCQECCA3piyBpDugsMf49AFCwe76w3kaNaz7grf2fxFFUl986EIZC4paH6kZC2ZBH5S61PobxkkMP14hSj57ZAB",
                        );
                        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
                        //for debug only!
                        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                        
                        $resp = curl_exec($curl);
                        $resp = json_decode($resp, true);
                        curl_close($curl);
                        
                        // get the image and store it in local system.
                        $ext_array = explode('/',$value['messages'][0]['document']['mime_type']);
                        $ext = $ext_array[1];
                        $fp = fopen ('../wb_documents/'.$value['messages'][0]['document']['id'].'.'.$ext, 'w+');              // open file handle
                        $ch = curl_init($resp['url']);
                        $headers = array(
                           "Authorization: Bearer EAAPlT7uHpmkBO5iAlx58LpC8hRJ4ZBOvpxXiN7lNkZBzmTuD7oSAvYZCScghFc8kmBF4jJyW75ugv1vrfShIGAuPECk8dAvrGBzMJvDnIYBOgiWsTvaz9UejhwQVhCQECCA3piyBpDugsMf49AFCwe76w3kaNaz7grf2fxFFUl986EIZC4paH6kZC2ZBH5S61PobxkkMP14hSj57ZAB",
                        );
                        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        curl_setopt($ch, CURLOPT_FILE, $fp);
                        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
                        curl_setopt($ch, CURLOPT_TIMEOUT, 1000);
                        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
                        curl_setopt($ch, CURLOPT_VERBOSE, true);
                        curl_exec($ch);
                        curl_close($ch);
                        fclose($fp);
                        
                        $sql = "INSERT INTO tblwhatsapp_chats (waba_id, ph_id, wa_type,profile_name,wa_number,wamid,timestamp,mess_type,text_message,re_mess_id,re_emoji,media_caption,media_mime_type,media_hash,media_id,media_url,loc_name,loc_add,loc_lat,loc_long,loc_url)
                                VALUES ('".$entry['id']."','".$value['metadata']['phone_number_id']."','I','".$value['contacts'][0]['profile']['name']."','".$value['messages'][0]['from']."','".$value['messages'][0]['id']."','".date('Y-m-d H:i:s', strtotime('+4 hours',$value['messages'][0]['timestamp']))."','".$type."','','','','".$value['messages'][0]['document']['caption']."','".$value['messages'][0]['document']['mime_type']."','".$value['messages'][0]['document']['sha256']."','".$value['messages'][0]['document']['id']."','".$value['messages'][0]['document']['id'].'.'.$ext."','','','','','')";
                                
                        if (mysqli_query($conn, $sql)) {
                            $message = "New record created successfully";
                            file_put_contents("response.txt", $message);
                        } else {
                            $message = "Error: " . $sql . "<br>" . mysqli_error($conn);
                            file_put_contents("response.txt", $message);
                        }
                    }
                    elseif($type == "audio")
                    {
                        // need to hit the api to handle the media files.
                        $url = "https://graph.facebook.com/v18.0/".$value['messages'][0]['audio']['id']."/";
    
                        $curl = curl_init($url);
                        curl_setopt($curl, CURLOPT_URL, $url);
                        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                        
                        $headers = array(
                           "Authorization: Bearer EAAPlT7uHpmkBO5iAlx58LpC8hRJ4ZBOvpxXiN7lNkZBzmTuD7oSAvYZCScghFc8kmBF4jJyW75ugv1vrfShIGAuPECk8dAvrGBzMJvDnIYBOgiWsTvaz9UejhwQVhCQECCA3piyBpDugsMf49AFCwe76w3kaNaz7grf2fxFFUl986EIZC4paH6kZC2ZBH5S61PobxkkMP14hSj57ZAB",
                        );
                        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
                        //for debug only!
                        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                        
                        $resp = curl_exec($curl);
                        $resp = json_decode($resp, true);
                        curl_close($curl);
                        
                        // get the image and store it in local system.
                        $ext_array = explode('/',$value['messages'][0]['audio']['mime_type']);
                        $ext = $ext_array[1];
                        $fp = fopen ('../wb_audios/'.$value['messages'][0]['audio']['id'].'.'.$ext, 'w+');              // open file handle
                        $ch = curl_init($resp['url']);
                        $headers = array(
                           "Authorization: Bearer EAAPlT7uHpmkBO5iAlx58LpC8hRJ4ZBOvpxXiN7lNkZBzmTuD7oSAvYZCScghFc8kmBF4jJyW75ugv1vrfShIGAuPECk8dAvrGBzMJvDnIYBOgiWsTvaz9UejhwQVhCQECCA3piyBpDugsMf49AFCwe76w3kaNaz7grf2fxFFUl986EIZC4paH6kZC2ZBH5S61PobxkkMP14hSj57ZAB",
                        );
                        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        curl_setopt($ch, CURLOPT_FILE, $fp);
                        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
                        curl_setopt($ch, CURLOPT_TIMEOUT, 1000);
                        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
                        curl_setopt($ch, CURLOPT_VERBOSE, true);
                        curl_exec($ch);
                        curl_close($ch);
                        fclose($fp);
                        
                        $sql = "INSERT INTO tblwhatsapp_chats (waba_id, ph_id, wa_type,profile_name,wa_number,wamid,timestamp,mess_type,text_message,re_mess_id,re_emoji,media_caption,media_mime_type,media_hash,media_id,media_url,loc_name,loc_add,loc_lat,loc_long,loc_url)
                                VALUES ('".$entry['id']."','".$value['metadata']['phone_number_id']."','I','".$value['contacts'][0]['profile']['name']."','".$value['messages'][0]['from']."','".$value['messages'][0]['id']."','".date('Y-m-d H:i:s', strtotime('+4 hours',$value['messages'][0]['timestamp']))."','".$type."','','','','".$value['messages'][0]['audio']['caption']."','".$value['messages'][0]['audio']['mime_type']."','".$value['messages'][0]['audio']['sha256']."','".$value['messages'][0]['audio']['id']."','".$value['messages'][0]['audio']['id'].'.'.$ext."','','','','','')";
                                
                        if (mysqli_query($conn, $sql)) {
                            $message = "New record created successfully";
                            file_put_contents("response.txt", $message);
                        } else {
                            $message = "Error: " . $sql . "<br>" . mysqli_error($conn);
                            file_put_contents("response.txt", $message);
                        }
                    }
                    elseif($type == "video")
                    {
                        // need to hit the api to handle the media files.
                        $url = "https://graph.facebook.com/v18.0/".$value['messages'][0]['video']['id']."/";
    
                        $curl = curl_init($url);
                        curl_setopt($curl, CURLOPT_URL, $url);
                        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                        
                        $headers = array(
                           "Authorization: Bearer EAAPlT7uHpmkBO5iAlx58LpC8hRJ4ZBOvpxXiN7lNkZBzmTuD7oSAvYZCScghFc8kmBF4jJyW75ugv1vrfShIGAuPECk8dAvrGBzMJvDnIYBOgiWsTvaz9UejhwQVhCQECCA3piyBpDugsMf49AFCwe76w3kaNaz7grf2fxFFUl986EIZC4paH6kZC2ZBH5S61PobxkkMP14hSj57ZAB",
                        );
                        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
                        //for debug only!
                        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                        
                        $resp = curl_exec($curl);
                        $resp = json_decode($resp, true);
                        curl_close($curl);
                        
                        // get the image and store it in local system.
                        $ext_array = explode('/',$value['messages'][0]['video']['mime_type']);
                        $ext = $ext_array[1];
                        $fp = fopen ('../wb_videos/'.$value['messages'][0]['video']['id'].'.'.$ext, 'w+');              // open file handle
                        $ch = curl_init($resp['url']);
                        $headers = array(
                           "Authorization: Bearer EAAPlT7uHpmkBO5iAlx58LpC8hRJ4ZBOvpxXiN7lNkZBzmTuD7oSAvYZCScghFc8kmBF4jJyW75ugv1vrfShIGAuPECk8dAvrGBzMJvDnIYBOgiWsTvaz9UejhwQVhCQECCA3piyBpDugsMf49AFCwe76w3kaNaz7grf2fxFFUl986EIZC4paH6kZC2ZBH5S61PobxkkMP14hSj57ZAB",
                        );
                        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        curl_setopt($ch, CURLOPT_FILE, $fp);
                        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
                        curl_setopt($ch, CURLOPT_TIMEOUT, 1000);
                        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
                        curl_setopt($ch, CURLOPT_VERBOSE, true);
                        curl_exec($ch);
                        curl_close($ch);
                        fclose($fp);
                        
                        $sql = "INSERT INTO tblwhatsapp_chats (waba_id, ph_id, wa_type,profile_name,wa_number,wamid,timestamp,mess_type,text_message,re_mess_id,re_emoji,media_caption,media_mime_type,media_hash,media_id,media_url,loc_name,loc_add,loc_lat,loc_long,loc_url)
                                VALUES ('".$entry['id']."','".$value['metadata']['phone_number_id']."','I','".$value['contacts'][0]['profile']['name']."','".$value['messages'][0]['from']."','".$value['messages'][0]['id']."','".date('Y-m-d H:i:s', strtotime('+4 hours',$value['messages'][0]['timestamp']))."','".$type."','','','','".$value['messages'][0]['video']['caption']."','".$value['messages'][0]['video']['mime_type']."','".$value['messages'][0]['video']['sha256']."','".$value['messages'][0]['video']['id']."','".$value['messages'][0]['video']['id'].'.'.$ext."','','','','','')";
                                
                        if (mysqli_query($conn, $sql)) {
                            $message = "New record created successfully";
                            file_put_contents("response.txt", $message);
                        } else {
                            $message = "Error: " . $sql . "<br>" . mysqli_error($conn);
                            file_put_contents("response.txt", $message);
                        }
                    }
                    elseif($type == "sticker")
                    {
                        // need to hit the api to handle the media files.
                        $url = "https://graph.facebook.com/v18.0/".$value['messages'][0]['sticker']['id']."/";
    
                        $curl = curl_init($url);
                        curl_setopt($curl, CURLOPT_URL, $url);
                        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                        
                        $headers = array(
                           "Authorization: Bearer EAAPlT7uHpmkBO5iAlx58LpC8hRJ4ZBOvpxXiN7lNkZBzmTuD7oSAvYZCScghFc8kmBF4jJyW75ugv1vrfShIGAuPECk8dAvrGBzMJvDnIYBOgiWsTvaz9UejhwQVhCQECCA3piyBpDugsMf49AFCwe76w3kaNaz7grf2fxFFUl986EIZC4paH6kZC2ZBH5S61PobxkkMP14hSj57ZAB",
                        );
                        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
                        //for debug only!
                        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                        
                        $resp = curl_exec($curl);
                        $resp = json_decode($resp, true);
                        curl_close($curl);
                        
                        // get the image and store it in local system.
                        $ext_array = explode('/',$value['messages'][0]['sticker']['mime_type']);
                        $ext = $ext_array[1];
                        $fp = fopen ('../wb_stickers/'.$value['messages'][0]['sticker']['id'].'.'.$ext, 'w+');              // open file handle
                        $ch = curl_init($resp['url']);
                        $headers = array(
                           "Authorization: Bearer EAAPlT7uHpmkBO5iAlx58LpC8hRJ4ZBOvpxXiN7lNkZBzmTuD7oSAvYZCScghFc8kmBF4jJyW75ugv1vrfShIGAuPECk8dAvrGBzMJvDnIYBOgiWsTvaz9UejhwQVhCQECCA3piyBpDugsMf49AFCwe76w3kaNaz7grf2fxFFUl986EIZC4paH6kZC2ZBH5S61PobxkkMP14hSj57ZAB",
                        );
                        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                        curl_setopt($ch, CURLOPT_FILE, $fp);
                        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
                        curl_setopt($ch, CURLOPT_TIMEOUT, 1000);
                        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
                        curl_setopt($ch, CURLOPT_VERBOSE, true);
                        curl_exec($ch);
                        curl_close($ch);
                        fclose($fp);
                        
                        $sql = "INSERT INTO tblwhatsapp_chats (waba_id, ph_id, wa_type,profile_name,wa_number,wamid,timestamp,mess_type,text_message,re_mess_id,re_emoji,media_caption,media_mime_type,media_hash,media_id,media_url,loc_name,loc_add,loc_lat,loc_long,loc_url)
                                VALUES ('".$entry['id']."','".$value['metadata']['phone_number_id']."','I','".$value['contacts'][0]['profile']['name']."','".$value['messages'][0]['from']."','".$value['messages'][0]['id']."','".date('Y-m-d H:i:s', strtotime('+4 hours',$value['messages'][0]['timestamp']))."','".$type."','','','','','".$value['messages'][0]['sticker']['mime_type']."','".$value['messages'][0]['sticker']['sha256']."','".$value['messages'][0]['sticker']['id']."','".$value['messages'][0]['sticker']['id'].'.'.$ext."','','','','','')";
                                
                        if (mysqli_query($conn, $sql)) {
                            $message = "New record created successfully";
                            file_put_contents("response.txt", $message);
                        } else {
                            $message = "Error: " . $sql . "<br>" . mysqli_error($conn);
                            file_put_contents("response.txt", $message);
                        }
                    }
                    elseif($type == "location")
                    {
                        $sql = "INSERT INTO tblwhatsapp_chats (waba_id, ph_id, wa_type,profile_name,wa_number,wamid,timestamp,mess_type,text_message,re_mess_id,re_emoji,media_caption,media_mime_type,media_hash,media_id,media_url,loc_name,loc_add,loc_lat,loc_long,loc_url)
                                VALUES ('".$entry['id']."','".$value['metadata']['phone_number_id']."','I','".$value['contacts'][0]['profile']['name']."','".$value['messages'][0]['from']."','".$value['messages'][0]['id']."','".date('Y-m-d H:i:s', strtotime('+4 hours',$value['messages'][0]['timestamp']))."','location','','','','','','','','','".$value['messages'][0]['location']['name']."','".$value['messages'][0]['location']['address']."','".$value['messages'][0]['location']['latitude']."','".$value['messages'][0]['location']['longitude']."','".str_replace("\\","",$value['messages'][0]['location']['url'])."')";
                                
                        if (mysqli_query($conn, $sql)) {
                            $message = "New record created successfully";
                            file_put_contents("response.txt", $message);
                        } else {
                            $message = "Error: " . $sql . "<br>" . mysqli_error($conn);
                            file_put_contents("response.txt", $message);
                        }
                    }
                }
            }
        }
    }
    
    header("Location: https://crm.invesq.com/new-crm/cron/send_whatsapp_notification");
    
    // Return a 200 OK response to acknowledge receipt of the event
    http_response_code(200);

?>