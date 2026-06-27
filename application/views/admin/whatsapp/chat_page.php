<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<link rel="stylesheet" type="text/css" id="inter-font" href="<?php echo APP_CHAT_TEMPLATE_PATH; ?>css/darshan.css">
<?php 
    $wa_number = $this->input->get('number')?intval($this->input->get('number')):'';
    $wa_name   = $this->input->get('name')?$this->input->get('name'):'';
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <!-- custom whatsapp web code start -->
            <div class="" id="app">
                <div class="_1Fm4m _1h2dM app-wrapper-web os-win">
                    <div class="wa-popovers-bucket"></div>
                    <span class=""></span>
                    <span class=""></span>
                    <span class="" id="media_open_form"></span>
                    <span class=""></span>
                    <span class=""></span>
                    <span class=""></span>
                    <div class="two _1jJ70" tabindex="-1">
                        <div class="snyj76hw an6tjemt jbm6vef4 bbl9m3t3 ora14ekb nv3qcefw"></div>
                        <div class="_2QgSC">
                            <div class="_2Ts6i _3RGKj _318SY">
                                <span class="lhggkp7q qq0sjtgm ebjesfe0 jxacihee tkdu00h0">
                                    <div style="height: 100%; transform: translateX(0%);" class="lhggkp7q qq0sjtgm ebjesfe0 jxacihee tkdu00h0 hide" id="profile_content" tabindex="-1">
                                        <span class="ppled2lx tkdu00h0 gfz4du6o r7fjleex lhggkp7q qq0sjtgm ln8gz9je">
                                            <div class="g6kkip0l p357zi0d f8m0rgwh ppled2lx tkdu00h0 gfz4du6o r7fjleex jv8uhy2r lhggkp7q qq0sjtgm ln8gz9je _3cjY2 copyable-area">
                                                <header class="nbczt5ty cm280p3y p357zi0d kk3akd72 f8m0rgwh kcgo1i74 ga8gq0dm iffbo4e8 emzwyjt3 dmous0d2 hpebpoc7">
                                                    <div class="p357zi0d kk3akd72 gndfcl4n ln8gz9je rk2490ta m0jbzij3 thr4l2wc i5tg98hk f9ovudaz przvwfww gx1rr48f">
                                                       <div class="kk3akd72 iqmas3e4">
                                                          <div role="button" tabindex="0" aria-label="Back" class="kk3akd72 dmous0d2 fewfhwl7 ajgl1lbb ltyqj8pj" onclick="javascript:show_profile(0);">
                                                             <span data-icon="back" class="">
                                                                <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                                   <title>back</title>
                                                                   <path fill="currentColor" d="M12,4l1.4,1.4L7.8,11H20v2H7.8l5.6,5.6L12,20l-8-8L12,4z"></path>
                                                                </svg>
                                                             </span>
                                                          </div>
                                                       </div>
                                                       <div title="Profile" class="c32ccnay ggj6brxn empurrkj if44n927 gfz4du6o r7fjleex iqrewfee qmieapo1 fd365im1 fj2md7hy aoi073rw hnx8ox4h">
                                                          <h1 class="mrcito7c r96muop5" aria-label="">Profile</h1>
                                                       </div>
                                                    </div>
                                                 </header>
                                                <div class="g0rxnol2 thghmljt p357zi0d rjo8vgbg ggj6brxn f8m0rgwh gfz4du6o ag5g9lrv bs7a17vp">
                                                    <div class="gsqs0kct oauresqk efgp0a3n tio0brup g0rxnol2 tvf2evcx oq44ahr5 lb5m6g5c mpdn4nr2 lkjmyc96 gaujl5hk bcymb0na aiput80m e8k79tju">
                                                       <div class="lhggkp7q qq0sjtgm tkdu00h0 ln8gz9je lgqobh8t gfz4du6o r7fjleex qhhg16yg r0y3w5wp inhfwwbr">
                                                          <div tabindex="-1" class="xpdSq _3xH7K" aria-label="Photo" role="button">
                                                             <div class="_2zgiY _2nK5T" title="Photo" dir="ltr" tabindex="0" role="button">
                                                                <div class="_2-Mqo">
                                                                </div>
                                                                <span class=""></span>
                                                             </div>
                                                          </div>
                                                          <div class="lhggkp7q i7sa5vq0 fcd3cnzj jnl3jror m62443ks" aria-hidden="true">
                                                             <div role="button" tabindex="-1" class="p357zi0d gndfcl4n ac2vgrno dyxdk6fi m3o1wsh7 i5tg98hk f9ovudaz przvwfww gx1rr48f f8jlpxt4 hnx8ox4h k17s6i4e ofejerhi pbdh3dnj g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb a27i2aag rtx6r8la e3b81npk oa9ii99z p1ii4mzz tt8xd2xn k1jo73ug mpdn4nr2 isfiuinm t2osvumt rlyqw2q9">
                                                                <span data-icon="pencil" class="jq3rn4u7">
                                                                   <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                                      <title>pencil</title>
                                                                      <path fill="currentColor" d="M3.95,16.7v3.4h3.4l9.8-9.9l-3.4-3.4L3.95,16.7z M19.75,7.6c0.4-0.4,0.4-0.9,0-1.3 l-2.1-2.1c-0.4-0.4-0.9-0.4-1.3,0l-1.6,1.6l3.4,3.4L19.75,7.6z"></path>
                                                                   </svg>
                                                                </span>
                                                             </div>
                                                          </div>
                                                       </div>
                                                       <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 ac2vgrno sap93d0t r15c9g6i g0rxnol2 c6fxfv2p cf33ckg6 sjyhwr5o qxlgi08w lvp0u6in pz0xruzv k1jo73ug isfiuinm">
                                                          <div class="d1poss59 gyj32ejw cmcp1to6 eg0col54 is0s2vyk bqpwlx4t j5tcbkoq hx27gwwv ig3kka7n a57u14ck a4bg1r4i h1a3x9ys nf75xe5g pvwszkuq a985gkl7 pp0mj9gn">
                                                             <div tabindex="-1" class="_3xH7K" style="width: 152px; height: 152px;" aria-label="Photo" role="button">
                                                                <div class="_2zgiY _2nK5T" title="Photo" dir="ltr" tabindex="0" role="button">
                                                                   <div class="_2-Mqo">
                                                                      <div class="_2pktu">
                                                                         <div style="position: absolute; width: 152px; height: 152px; top: 0px; left: 0px;"><img src="<?php echo $profile_details['data'][0]['profile_picture_url']; ?>" alt="" style="height: 100%; width: 100%; visibility: visible;" class="_11JPr" tabindex="-1"></div>
                                                                      </div>
                                                                   </div>
                                                                   <span class=""></span>
                                                                </div>
                                                                <input type="file" accept="image/gif,image/jpeg,image/jpg,image/png" style="display: none;">
                                                             </div>
                                                          </div>
                                                       </div>
                                                    </div>
                                                    <div>
                                                       <div class="gsqs0kct oauresqk efgp0a3n tio0brup g0rxnol2 tvf2evcx oq44ahr5 lb5m6g5c bvhm1occ lkjmyc96 i5tg98hk bcymb0na lzi2pvmc e8k79tju">
                                                          <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t r15c9g6i tt8xd2xn">
                                                             <div class="tvf2evcx oq44ahr5 lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 i94gqilv s4k44ver arjqkcag ma4rpf0l">
                                                                <span data-icon="account-box" class="">
                                                                   <svg viewBox="0 0 25 24" height="24" width="25" preserveAspectRatio="xMidYMid meet" class="i94gqilv bmot90v7" fill="none">
                                                                      <title>account-box</title>
                                                                      <path d="M3.5 5V19C3.5 20.1 4.39 21 5.5 21H19.5C20.6 21 21.5 20.1 21.5 19V5C21.5 3.9 20.6 3 19.5 3H5.5C4.39 3 3.5 3.9 3.5 5ZM15.5 9C15.5 10.66 14.16 12 12.5 12C10.84 12 9.5 10.66 9.5 9C9.5 7.34 10.84 6 12.5 6C14.16 6 15.5 7.34 15.5 9ZM6.5 17C6.5 15 10.5 13.9 12.5 13.9C14.5 13.9 18.5 15 18.5 17V18H6.5V17Z" fill="currentColor"></path>
                                                                   </svg>
                                                                </span>
                                                             </div>
                                                             <div class="ggj6brxn m0h2a7mj rjo8vgbg j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 gfz4du6o r7fjleex jgi8eev7 fhfm09ip">
                                                                <div>
                                                                   <div><?php echo get_staff_full_name(); ?></div>
                                                                   <div class="t35qvd06 dsh4tgtl jgi8eev7 dkeqio29">This name will be visible to your WhatsApp customers and can be edited from the app on your mobile device.</div>
                                                                </div>
                                                             </div>
                                                          </div>
                                                          <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t r15c9g6i e3miq1pi">
                                                             <div class="tvf2evcx oq44ahr5 lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 i94gqilv s4k44ver arjqkcag iin4x6c7">
                                                                <span data-icon="business-description" class="">
                                                                   <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="i94gqilv bmot90v7" version="1.1">
                                                                      <title>business-description</title>
                                                                      <desc>Created with Sketch.</desc>
                                                                      <defs></defs>
                                                                      <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                         <path d="M3.55479575,5.11130106 L20.4434947,5.11130106 L20.4434947,3 L3.55479575,3 L3.55479575,5.11130106 Z M3.55479575,6.16780637 L2.5,11.4469138 L2.5,13.5582149 L3.55479575,13.5582149 L3.55479575,19.8904085 L14.1095915,19.8904085 L14.1095915,13.5582149 L18.3339032,13.5582149 L18.3339032,19.8904085 L20.4452042,19.8904085 L20.4452042,13.5582149 L21.5,13.5582149 L21.5,11.4469138 L20.4452042,6.16780637 L3.55479575,6.16780637 Z M5.66609681,17.780817 L11.9982904,17.780817 L11.9982904,13.5582149 L5.66609681,13.5582149 L5.66609681,17.780817 Z" id="Page-1-Copy" fill="currentColor"></path>
                                                                         <g id="slices" transform="translate(0.000000, -198.000000)"></g>
                                                                      </g>
                                                                   </svg>
                                                                </span>
                                                             </div>
                                                             <div class="ggj6brxn m0h2a7mj rjo8vgbg j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 gfz4du6o r7fjleex jgi8eev7 fhfm09ip">
                                                                <div tabindex="-1" class="_38pm5 _16fqT">
                                                                   <div class="_2Mre- _1tgCt" dir="ltr">
                                                                      <div class="_1mDG-"><span dir="auto" aria-label="" style="min-height: 0px;" class="i033jvx7 _11JPr selectable-text copyable-text"><?php echo $profile_details['data'][0]['description']; ?></div>
                                                                      <span class="dveJL"></span>
                                                                      <span class="_31Hpr">
                                                                         <button class="i5tg98hk f9ovudaz przvwfww gx1rr48f shdiholb phqmzxqs gtscxtjd ajgl1lbb thr4l2wc fl2x09zf r2wk4q3o nnij903c lr2nq6lc _3Ia3h" tabindex="0" title="Click to edit Business Description" type="button">
                                                                            <span data-icon="pencil" class="_2MviD">
                                                                               <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                                                  <title>pencil</title>
                                                                                  <path fill="currentColor" d="M3.95,16.7v3.4h3.4l9.8-9.9l-3.4-3.4L3.95,16.7z M19.75,7.6c0.4-0.4,0.4-0.9,0-1.3 l-2.1-2.1c-0.4-0.4-0.9-0.4-1.3,0l-1.6,1.6l3.4,3.4L19.75,7.6z"></path>
                                                                               </svg>
                                                                            </span>
                                                                         </button>
                                                                      </span>
                                                                   </div>
                                                                </div>
                                                             </div>
                                                          </div>
                                                          <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t r15c9g6i e3miq1pi">
                                                             <div class="tvf2evcx oq44ahr5 lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 i94gqilv s4k44ver arjqkcag">
                                                                <span data-icon="business-category" class="">
                                                                   <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="i94gqilv bmot90v7" version="1.1">
                                                                      <title>business-category</title>
                                                                      <desc>Created with Sketch.</desc>
                                                                      <defs></defs>
                                                                      <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                         <path d="M5.60860827,7.15515467 C4.78378352,7.15515467 4.06206187,6.43343302 4.06206187,5.60860827 C4.06206187,4.78378352 4.78378352,4.06206187 5.60860827,4.06206187 C6.43343302,4.06206187 7.15515467,4.78378352 7.15515467,5.60860827 C7.15515467,6.43343302 6.43343302,7.15515467 5.60860827,7.15515467 M22.0020001,11.897897 L12.7227217,2.61861856 C12.4134124,2.20620619 11.897897,2 11.2792784,2 L4.06206187,2 C2.92792784,2 2,2.92792784 2,4.06206187 L2,11.2792784 C2,11.897897 2.20620619,12.4134124 2.61861856,12.7227217 L11.897897,22.0020001 C12.3103093,22.4144125 12.8258248,22.6206187 13.3413403,22.6206187 C13.9599588,22.6206187 14.4754743,22.4144125 14.7847836,22.0020001 L22.0020001,14.7847836 C22.4144125,14.3723712 22.6206187,13.8568557 22.6206187,13.3413403 C22.6206187,12.7227217 22.4144125,12.2072063 22.0020001,11.897897" id="Page-1-Copy-2" fill="currentColor"></path>
                                                                         <g id="slices" transform="translate(0.000000, -234.000000)"></g>
                                                                      </g>
                                                                   </svg>
                                                                </span>
                                                             </div>
                                                             <div class="ggj6brxn m0h2a7mj rjo8vgbg j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 gfz4du6o r7fjleex jgi8eev7 fhfm09ip qt60bha0">
                                                                <div>Professional services</div>
                                                             </div>
                                                             <div>
                                                                <button class="i5tg98hk f9ovudaz przvwfww gx1rr48f shdiholb phqmzxqs cs9t9or5 ajgl1lbb thr4l2wc fl2x09zf r2wk4q3o nnij903c lr2nq6lc" tabindex="0" type="button" aria-label="Click to edit Categories">
                                                                   <span data-icon="pencil" class="">
                                                                      <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                                         <title>pencil</title>
                                                                         <path fill="currentColor" d="M3.95,16.7v3.4h3.4l9.8-9.9l-3.4-3.4L3.95,16.7z M19.75,7.6c0.4-0.4,0.4-0.9,0-1.3 l-2.1-2.1c-0.4-0.4-0.9-0.4-1.3,0l-1.6,1.6l3.4,3.4L19.75,7.6z"></path>
                                                                      </svg>
                                                                   </span>
                                                                </button>
                                                             </div>
                                                          </div>
                                                          <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t r15c9g6i e3miq1pi">
                                                             <div class="tvf2evcx oq44ahr5 lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 i94gqilv s4k44ver arjqkcag iin4x6c7">
                                                                <span data-icon="business-address" class="">
                                                                   <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="i94gqilv bmot90v7" version="1.1">
                                                                      <title>business-address</title>
                                                                      <desc>Created with Sketch.</desc>
                                                                      <defs></defs>
                                                                      <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                         <path d="M12.0497571,11.9753826 C10.5804884,11.9753826 9.42411942,10.8207142 9.42411942,9.34974492 C9.42411942,7.88047615 10.5804884,6.72580776 12.0497571,6.72580776 C13.5190259,6.72580776 14.6753948,7.88047615 14.6753948,9.34974492 C14.6753948,10.8207142 13.5190259,11.9753826 12.0497571,11.9753826 M12.0497571,2 C7.95485066,2 4.70001221,5.25483845 4.70001221,9.34974492 C4.70001221,14.8101871 12.0497571,23 12.0497571,23 C12.0497571,23 19.399502,14.8101871 19.399502,9.34974492 C19.399502,5.25483845 16.1446636,2 12.0497571,2" id="Fill-1" fill="currentColor"></path>
                                                                         <g id="slices"></g>
                                                                      </g>
                                                                   </svg>
                                                                </span>
                                                             </div>
                                                             <div class="ggj6brxn m0h2a7mj rjo8vgbg j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 gfz4du6o r7fjleex jgi8eev7 fhfm09ip">
                                                                <div tabindex="-1" class="_38pm5 _16fqT">
                                                                   <div class="_2Mre- _1tgCt" dir="ltr">
                                                                      <div class="_1mDG-"><span dir="auto" aria-label="" style="min-height: 0px;" class="i033jvx7 _11JPr selectable-text copyable-text"><span dir="ltr" class="f804f6gw ln8gz9je"><?php echo $profile_details['data'][0]['address']; ?></span></span>
                                                                      </div>
                                                                      <span class="dveJL"></span>
                                                                      <span class="_31Hpr">
                                                                         <button class="i5tg98hk f9ovudaz przvwfww gx1rr48f shdiholb phqmzxqs gtscxtjd ajgl1lbb thr4l2wc fl2x09zf r2wk4q3o nnij903c lr2nq6lc _3Ia3h" tabindex="0" title="Click to edit Business Address" type="button">
                                                                            <span data-icon="pencil" class="_2MviD">
                                                                               <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                                                  <title>pencil</title>
                                                                                  <path fill="currentColor" d="M3.95,16.7v3.4h3.4l9.8-9.9l-3.4-3.4L3.95,16.7z M19.75,7.6c0.4-0.4,0.4-0.9,0-1.3 l-2.1-2.1c-0.4-0.4-0.9-0.4-1.3,0l-1.6,1.6l3.4,3.4L19.75,7.6z"></path>
                                                                               </svg>
                                                                            </span>
                                                                         </button>
                                                                      </span>
                                                                   </div>
                                                                </div>
                                                             </div>
                                                          </div>
                                                          <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t r15c9g6i e3miq1pi">
                                                             <div class="tvf2evcx oq44ahr5 lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 i94gqilv s4k44ver arjqkcag iin4x6c7">
                                                                <span data-icon="business-email" class="">
                                                                   <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="i94gqilv bmot90v7" version="1.1">
                                                                      <title>business-email</title>
                                                                      <desc>Created with Sketch.</desc>
                                                                      <defs></defs>
                                                                      <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                         <path d="M20.9169216,8.25409863 L12.2871787,13.5717219 L3.65743574,8.25409863 L3.65743574,6.12704932 L12.2871787,11.4446726 L20.9169216,6.12704932 L20.9169216,8.25409863 Z M20.9169216,4 L3.65743574,4 C2.47084608,4 1.51078718,4.95717219 1.51078718,6.12704932 L1.5,18.8893452 C1.5,20.0592223 2.47084608,21.0163945 3.65743574,21.0163945 L20.9169216,21.0163945 C22.1035113,21.0163945 23.0743574,20.0592223 23.0743574,18.8893452 L23.0743574,6.12704932 C23.0743574,4.95717219 22.1035113,4 20.9169216,4 L20.9169216,4 Z" fill="currentColor"></path>
                                                                         <g id="slices" transform="translate(0.000000, -480.000000)"></g>
                                                                      </g>
                                                                   </svg>
                                                                </span>
                                                             </div>
                                                             <div class="ggj6brxn m0h2a7mj rjo8vgbg j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 gfz4du6o r7fjleex jgi8eev7 fhfm09ip">
                                                                <div tabindex="-1" class="_38pm5 _16fqT">
                                                                   <div class="_2Mre- _1tgCt" dir="ltr">
                                                                      <div class="_1mDG-"><span dir="auto" aria-label="" style="min-height: 0px;" class="i033jvx7 _11JPr selectable-text copyable-text"><span dir="ltr" class="f804f6gw ln8gz9je"><?php echo $profile_details['data'][0]['email']; ?></span></span></div>
                                                                      <span class="dveJL"></span>
                                                                      <span class="_31Hpr">
                                                                         <button class="i5tg98hk f9ovudaz przvwfww gx1rr48f shdiholb phqmzxqs gtscxtjd ajgl1lbb thr4l2wc fl2x09zf r2wk4q3o nnij903c lr2nq6lc _3Ia3h" tabindex="0" title="Click to edit Email Address" type="button">
                                                                            <span data-icon="pencil" class="_2MviD">
                                                                               <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                                                  <title>pencil</title>
                                                                                  <path fill="currentColor" d="M3.95,16.7v3.4h3.4l9.8-9.9l-3.4-3.4L3.95,16.7z M19.75,7.6c0.4-0.4,0.4-0.9,0-1.3 l-2.1-2.1c-0.4-0.4-0.9-0.4-1.3,0l-1.6,1.6l3.4,3.4L19.75,7.6z"></path>
                                                                               </svg>
                                                                            </span>
                                                                         </button>
                                                                      </span>
                                                                   </div>
                                                                   <div class="_1PNsh"></div>
                                                                </div>
                                                             </div>
                                                          </div>
                                                          <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t r15c9g6i fgtikrv0">
                                                             <div class="tvf2evcx oq44ahr5 lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 i94gqilv s4k44ver arjqkcag iin4x6c7">
                                                                <span data-icon="business-website" class="">
                                                                   <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="i94gqilv bmot90v7" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                                      <title>business-website</title>
                                                                      <path id="Fill-1-Copy" fill="currentColor" enable-background="new    " d="M18.4,17.7c-0.3-0.8-1-1.5-2-1.5h-1v-3.1 c0-0.6-0.4-1-1-1H8.2V10h2.1c0.6,0,1-0.4,1-1V6.9h2.1c1.1,0,2.1-0.9,2.1-2.1V4.4c3,1.3,5.2,4.3,5.2,7.7 C20.6,14.3,19.8,16.3,18.4,17.7L18.4,17.7z M11,20.6C6.8,20,3.4,16.4,3.4,12c0-0.7,0.1-1.3,0.2-1.9l5.2,5.2v1.1c0,1.2,1,2.2,2.2,2.2 V20.6z M12,1.5C6.2,1.5,1.5,6.2,1.5,12S6.2,22.5,12,22.5S22.5,17.8,22.5,12S17.8,1.5,12,1.5L12,1.5z"></path>
                                                                   </svg>
                                                                </span>
                                                             </div>
                                                             <div class="ggj6brxn m0h2a7mj rjo8vgbg j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 gfz4du6o r7fjleex jgi8eev7 fhfm09ip">
                                                                <div>
                                                                   <div tabindex="-1" class="_38pm5 _16fqT">
                                                                      <div class="_2Mre- _1tgCt" dir="ltr">
                                                                         <div class="_1mDG-"><span dir="auto" aria-label="" style="min-height: 0px;" class="i033jvx7 _11JPr selectable-text copyable-text"><span dir="ltr" class="f804f6gw ln8gz9je"><?php echo $profile_details['data'][0]['websites'][0]; ?></span></span></div>
                                                                         <span class="dveJL"></span>
                                                                         <span class="_31Hpr">
                                                                            <button class="i5tg98hk f9ovudaz przvwfww gx1rr48f shdiholb phqmzxqs gtscxtjd ajgl1lbb thr4l2wc fl2x09zf r2wk4q3o nnij903c lr2nq6lc _3Ia3h" tabindex="0" title="Click to edit Website" type="button">
                                                                               <span data-icon="pencil" class="_2MviD">
                                                                                  <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                                                     <title>pencil</title>
                                                                                     <path fill="currentColor" d="M3.95,16.7v3.4h3.4l9.8-9.9l-3.4-3.4L3.95,16.7z M19.75,7.6c0.4-0.4,0.4-0.9,0-1.3 l-2.1-2.1c-0.4-0.4-0.9-0.4-1.3,0l-1.6,1.6l3.4,3.4L19.75,7.6z"></path>
                                                                                  </svg>
                                                                               </span>
                                                                            </button>
                                                                         </span>
                                                                      </div>
                                                                      <div class="_1PNsh"></div>
                                                                   </div>
                                                                </div>
                                                             </div>
                                                          </div>
                                                       </div>
                                                    </div>
                                                </div>
                                            </div>
                                       </span>
                                    </div>
                                </span>
                            </div>
                            <div class="_2Ts6i _2xAQV">
                                <span class="lhggkp7q qq0sjtgm ebjesfe0 jxacihee tkdu00h0"></span>
                            </div>
                        </div>
                        <div class="_2Ts6i _3RGKj">
                            <header class="g0rxnol2 ercejckq cm280p3y p357zi0d gndfcl4n kcgo1i74 ln8gz9je e8h85j61 emrlamx0 aiput80m lyvj5e2u l9g3jx6n f6ipylw5">
                                <div class="_3WByx">
                                    <div class="g0rxnol2 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb" onclick="javascript:show_profile(1);" tabindex="-1" role="button" aria-label="profile photo" class="g0rxnol2 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb" style="height: 40px; width: 40px; cursor: pointer;">
                                        <img src="<?php echo $profile_details['data'][0]['profile_picture_url']; ?>" alt="" draggable="false" class="g0rxnol2 f804f6gw ln8gz9je ppled2lx gfz4du6o r7fjleex g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb jpthtbts lyqpd7li bs7a17vp csshhazd _11JPr" tabindex="-1" style="visibility: visible;" />
                                    </div>
                                </div>
                                <div class="_604FD">
                                    <b><?php echo get_staff_full_name(); ?></b>
                                    <!-- <div class="_1sPvB _2XdMx">
                                       <span class="">
                                          <div class="_3NdAd" style="transform: scale(1); opacity: 1;">
                                             <div class="_3OtEr">
                                                <div aria-disabled="false" role="button" tabindex="0" class="_3ndVb fbgy3m38 ft2m32mm oq31bsqd nu34rnf1" data-tab="2" title="Advertise on Facebook" aria-label="Advertise on Facebook">
                                                   <span data-icon="business-advertise-outline" class="">
                                                      <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" fill="none">
                                                         <title>business-advertise-outline</title>
                                                         <path d="M19 13C18.7167 13 18.4792 12.9042 18.2875 12.7125C18.0958 12.5208 18 12.2833 18 12C18 11.7167 18.0958 11.4792 18.2875 11.2875C18.4792 11.0958 18.7167 11 19 11H21C21.2833 11 21.5208 11.0958 21.7125 11.2875C21.9042 11.4792 22 11.7167 22 12C22 12.2833 21.9042 12.5208 21.7125 12.7125C21.5208 12.9042 21.2833 13 21 13H19ZM18.4 19.4L16.8 18.2C16.5667 18.0333 16.4333 17.8167 16.4 17.55C16.3667 17.2833 16.4333 17.0333 16.6 16.8C16.7667 16.5667 16.9833 16.4333 17.25 16.4C17.5167 16.3667 17.7667 16.4333 18 16.6L19.6 17.8C19.8333 17.9667 19.9667 18.1833 20 18.45C20.0333 18.7167 19.9667 18.9667 19.8 19.2C19.6333 19.4333 19.4167 19.5667 19.15 19.6C18.8833 19.6333 18.6333 19.5667 18.4 19.4ZM18 7.4C17.7667 7.56666 17.5167 7.63333 17.25 7.6C16.9833 7.56666 16.7667 7.43333 16.6 7.2C16.4333 6.96666 16.3667 6.71666 16.4 6.45C16.4333 6.18333 16.5667 5.96666 16.8 5.8L18.4 4.6C18.6333 4.43333 18.8833 4.36666 19.15 4.4C19.4167 4.43333 19.6333 4.56666 19.8 4.8C19.9667 5.03333 20.0333 5.28333 20 5.55C19.9667 5.81666 19.8333 6.03333 19.6 6.2L18 7.4ZM6 19C5.44772 19 5 18.5523 5 18V15H4C3.45 15 2.97917 14.8042 2.5875 14.4125C2.19583 14.0208 2 13.55 2 13V11C2 10.45 2.19583 9.97916 2.5875 9.5875C2.97917 9.19583 3.45 9 4 9H8L11.475 6.9C11.8083 6.7 12.1458 6.7 12.4875 6.9C12.8292 7.1 13 7.39166 13 7.775V16.225C13 16.6083 12.8292 16.9 12.4875 17.1C12.1458 17.3 11.8083 17.3 11.475 17.1L8 15H7V18C7 18.5523 6.55228 19 6 19V19ZM14 15.35V8.65C14.45 9.05 14.8125 9.5375 15.0875 10.1125C15.3625 10.6875 15.5 11.3167 15.5 12C15.5 12.6833 15.3625 13.3125 15.0875 13.8875C14.8125 14.4625 14.45 14.95 14 15.35ZM11 14.45V9.55L8.55 11H4V13H8.55L11 14.45Z" fill="currentColor"></path>
                                                      </svg>
                                                   </span>
                                                </div>
                                                <span class=""></span>
                                             </div>
                                          </div>
                                          <div class="i8zz5kbb _3OtEr rOo0o">
                                             <div aria-disabled="false" role="button" tabindex="0" class="_3ndVb fbgy3m38 ft2m32mm oq31bsqd nu34rnf1" data-tab="2" title="Communities" aria-label="Communities">
                                                <span data-icon="community-outline" class="">
                                                   <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" fill="none">
                                                      <title>community-outline</title>
                                                      <path fill-rule="evenodd" clip-rule="evenodd" d="M6.37092 18.6728C6.22765 18.5403 6.10431 18.3762 6.00888 18.1973C5.88011 17.9559 5.80217 17.6876 5.79472 17.4335C5.77992 16.9291 5.75694 15.9341 5.81691 15.4918C5.84367 15.2944 5.89021 15.111 5.95079 14.9421C6.02312 14.7405 6.11792 14.5597 6.22835 14.3977C6.44698 14.077 6.72688 13.8296 7.01486 13.6386C7.04895 13.616 7.08314 13.5941 7.11736 13.5731C7.57933 13.2888 8.09602 13.1117 8.52831 12.9865C8.90306 12.878 9.34961 12.7693 9.85702 12.6823C10.485 12.5746 11.2062 12.5001 12 12.5001C12.7937 12.5001 13.5149 12.5746 14.1429 12.6823C14.6503 12.7693 15.0969 12.878 15.4716 12.9865C15.9039 13.1117 16.4206 13.2888 16.8826 13.5731C16.9168 13.5941 16.951 13.616 16.9851 13.6386C17.2731 13.8296 17.553 14.077 17.7716 14.3977C17.882 14.5597 17.9768 14.7405 18.0492 14.9421C18.1097 15.111 18.1563 15.2944 18.183 15.4918C18.243 15.9341 18.22 16.9291 18.2052 17.4335C18.1978 17.6876 18.1198 17.9559 17.9911 18.1973C17.8956 18.3762 17.7723 18.5403 17.629 18.6729C17.4138 18.872 17.1536 19 16.8756 19H7.12434C6.84632 19 6.58614 18.872 6.37092 18.6728ZM19.9606 15.4041C20.0099 15.9938 20.0031 16.2628 19.992 17C19.9887 17.22 19.985 17.3926 19.9822 17.4856C19.9692 17.9298 19.8643 18.6252 19.6869 19H22.6608C23.3769 19 23.9744 17.1535 23.9908 16.4244C24 16.0153 24.0117 16.2932 23.9736 15.9559C23.8921 15.2339 23.4788 14.7098 23.0245 14.3596C22.5875 14.0227 22.0691 13.8088 21.6087 13.6766C21.6029 13.675 21.5972 13.6733 21.5915 13.6717C21.5881 13.6707 21.5847 13.6698 21.5813 13.6688C21.5228 13.6524 21.4627 13.6362 21.401 13.6205C20.8883 13.49 20.2632 13.389 19.5555 13.389C19.5378 13.389 19.52 13.3891 19.5023 13.3892C19.4137 13.3898 19.3264 13.392 19.2405 13.3957C19.355 13.5637 19.4612 13.7454 19.5555 13.942C19.5647 13.9611 19.5738 13.9805 19.5828 13.9999C19.6332 14.1094 19.68 14.2234 19.7226 14.342C19.8237 14.6239 19.9007 14.9282 19.9447 15.253C19.9506 15.2963 19.9559 15.347 19.9606 15.4041ZM17.9339 11.4492C18.2894 11.7225 18.7156 11.9081 19.1802 11.9737C19.3028 11.991 19.4281 12 19.5555 12C20.1263 12 20.6553 11.8201 21.089 11.5141C21.7744 11.0305 22.2222 10.2319 22.2222 9.33C22.2222 7.85724 21.0283 6.67 19.5555 6.67C18.7591 6.67 18.0441 7.01722 17.5555 7.56905C17.1406 8.03762 16.8889 8.65371 16.8889 9.33C16.8889 9.57007 16.9206 9.80282 16.9801 10.0243C17.1343 10.5986 17.4753 11.0968 17.9339 11.4492ZM14.8977 9.61901C14.9641 9.52593 15.0262 9.42949 15.0835 9.33C15.3838 8.80927 15.5555 8.20499 15.5555 7.56C15.5555 7.36964 15.5406 7.18272 15.5117 7.00038C15.2434 5.30182 13.7733 4 12 4C10.2267 4 8.75657 5.30182 8.4882 7.00038C8.45939 7.18272 8.44443 7.36964 8.44443 7.56C8.44443 8.20499 8.61617 8.80927 8.91642 9.33C8.97378 9.42949 9.03584 9.52593 9.10229 9.61901C9.38894 10.0206 9.75728 10.3599 10.1831 10.6129C10.7148 10.9287 11.3362 11.11 12 11.11C12.6638 11.11 13.2851 10.9287 13.8168 10.6129C14.2427 10.3599 14.611 10.0206 14.8977 9.61901ZM7.01988 10.0243C7.07937 9.80282 7.1111 9.57007 7.1111 9.33C7.1111 8.65371 6.85934 8.03762 6.44443 7.56905C5.95581 7.01722 5.2409 6.67 4.44444 6.67C2.97168 6.67 1.77777 7.85724 1.77777 9.33C1.77777 10.2319 2.22555 11.0305 2.91093 11.5141C3.34469 11.8201 3.87362 12 4.44444 12C4.5718 12 4.6971 11.991 4.8197 11.9737C5.28435 11.9081 5.71054 11.7225 6.06606 11.4492C6.52463 11.0967 6.86561 10.5985 7.01988 10.0243ZM2.599 13.6205C2.53726 13.6362 2.47715 13.6524 2.41872 13.6688C2.41531 13.6698 2.41189 13.6707 2.40848 13.6717C2.40276 13.6733 2.39702 13.675 2.39128 13.6766C1.9309 13.8088 1.41245 14.0227 0.975466 14.3596C0.521192 14.7098 0.107939 15.2339 0.0263682 15.9559C-0.0117388 16.2932 2.95136e-05 17.0153 0.00922726 17.4244C0.0256195 18.1535 0.623061 19 1.33916 19H4.31303C4.13562 18.6252 4.03074 17.9298 4.01771 17.4856C4.01498 17.3926 4.01127 17.22 4.00795 17C3.99682 16.2628 3.99008 15.9938 4.03932 15.4041C4.04409 15.347 4.04938 15.2963 4.05525 15.253C4.09928 14.9282 4.17628 14.6239 4.27738 14.342C4.31992 14.2234 4.36671 14.1094 4.41718 13.9999C4.42615 13.9805 4.43524 13.9612 4.44444 13.942C4.53872 13.7454 4.64492 13.5636 4.7595 13.3957C4.67357 13.392 4.58626 13.3898 4.49762 13.3892C4.47995 13.3891 4.46224 13.389 4.44446 13.389C3.73676 13.389 3.11171 13.49 2.599 13.6205ZM12 14.5001C10.7893 14.5001 9.78078 14.706 9.08457 14.9076C8.70827 15.0166 8.39668 15.1342 8.16548 15.2764C7.94245 15.4137 7.86482 15.5296 7.83338 15.6173C7.81839 15.6591 7.80612 15.7064 7.79878 15.7605C7.79943 15.7557 7.7992 15.7596 7.7984 15.7735C7.79628 15.8102 7.79017 15.9159 7.78551 16.1142C7.77998 16.3491 7.77773 16.6382 7.77778 16.9391C7.77784 17.3256 7.78168 16.7121 7.78618 17H16.2138C16.2183 16.7121 16.2221 17.3256 16.2222 16.9391C16.2222 16.6383 16.22 16.3491 16.2144 16.1142C16.2098 15.9159 16.2037 15.8101 16.2016 15.7735C16.2007 15.7596 16.2005 15.7557 16.2012 15.7605C16.1938 15.7064 16.1816 15.6591 16.1666 15.6173C16.1351 15.5296 16.0575 15.4137 15.8345 15.2764C15.6033 15.1342 15.2917 15.0166 14.9154 14.9076C14.2192 14.706 13.2107 14.5001 12 14.5001ZM12 6C11.1441 6 10.4444 6.69763 10.4444 7.56C10.4444 8.41504 11.1368 9.11 12 9.11C12.8632 9.11 13.5555 8.41504 13.5555 7.56C13.5555 6.69763 12.8558 6 12 6Z" fill="currentColor"></path>
                                                   </svg>
                                                </span>
                                             </div>
                                             <span class=""></span>
                                          </div>
                                          <div class="_3OtEr">
                                             <div aria-disabled="false" role="button" tabindex="0" class="_3ndVb fbgy3m38 ft2m32mm oq31bsqd nu34rnf1" data-tab="2" title="Status" aria-label="Status">
                                                <span data-icon="status-outline" class="">
                                                   <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" fill="none">
                                                      <title>status-outline</title>
                                                      <path d="M13.5627 3.13663C13.6586 2.59273 14.1793 2.22466 14.7109 2.37438C15.7904 2.67842 16.8134 3.16256 17.7359 3.80858C18.9322 4.64624 19.9304 5.73574 20.6605 7.0005C21.3906 8.26526 21.8348 9.67457 21.9619 11.1294C22.06 12.2513 21.9676 13.3794 21.691 14.4662C21.5548 15.0014 20.9756 15.2682 20.4567 15.0793C19.9377 14.8903 19.6769 14.317 19.7996 13.7785C19.9842 12.9693 20.0421 12.1343 19.9695 11.3035C19.8678 10.1396 19.5124 9.01218 18.9284 8.00038C18.3443 6.98857 17.5457 6.11697 16.5887 5.44684C15.9055 4.96844 15.1535 4.601 14.3605 4.3561C13.8328 4.19314 13.4668 3.68052 13.5627 3.13663Z" fill="currentColor"></path>
                                                      <path d="M18.8943 17.785C19.3174 18.14 19.3758 18.7749 18.9803 19.1604C18.1773 19.9433 17.2465 20.5872 16.2257 21.0631C14.9022 21.6802 13.4595 22 11.9992 21.9999C10.5388 21.9998 9.09621 21.6798 7.77275 21.0625C6.75208 20.5865 5.82137 19.9424 5.01843 19.1595C4.62302 18.7739 4.68155 18.139 5.10467 17.784C5.52779 17.4291 6.15471 17.4898 6.55964 17.8654C7.16816 18.4298 7.86233 18.8974 8.61817 19.25C9.67695 19.7438 10.831 19.9998 11.9993 19.9999C13.1676 20 14.3217 19.7442 15.3806 19.2505C16.1365 18.898 16.8307 18.4304 17.4393 17.8661C17.8443 17.4906 18.4712 17.43 18.8943 17.785Z" fill="currentColor"></path>
                                                      <path d="M3.54265 15.0781C3.02367 15.267 2.44458 15.0001 2.30844 14.4649C2.03202 13.3781 1.93978 12.2502 2.03794 11.1283C2.16521 9.67361 2.60953 8.26444 3.33966 6.99984C4.06979 5.73523 5.06802 4.64587 6.2642 3.80832C7.18668 3.1624 8.20962 2.67833 9.28902 2.37434C9.82063 2.22462 10.3413 2.59271 10.4372 3.1366C10.5331 3.6805 10.1671 4.19311 9.63938 4.35607C8.84645 4.60094 8.09446 4.96831 7.41133 5.44663C6.45439 6.11667 5.65581 6.98816 5.0717 7.99985C4.4876 9.01153 4.13214 10.1389 4.03032 11.3026C3.95764 12.1334 4.01547 12.9683 4.19986 13.7775C4.32257 14.3159 4.06162 14.8892 3.54265 15.0781Z" fill="currentColor"></path>
                                                      <path fill-rule="evenodd" clip-rule="evenodd" d="M11.9999 16C14.2091 16 15.9999 14.2092 15.9999 12C15.9999 9.79088 14.2091 8.00002 11.9999 8.00002C9.7908 8.00002 7.99994 9.79088 7.99994 12C7.99994 14.2092 9.7908 16 11.9999 16ZM11.9999 18C15.3136 18 17.9999 15.3137 17.9999 12C17.9999 8.68631 15.3136 6.00002 11.9999 6.00002C8.68623 6.00002 5.99994 8.68631 5.99994 12C5.99994 15.3137 8.68623 18 11.9999 18Z" fill="currentColor"></path>
                                                   </svg>
                                                </span>
                                             </div>
                                             <span class=""></span>
                                          </div>
                                          <div class="_3OtEr rOo0o">
                                             <div aria-disabled="false" role="button" tabindex="0" class="_3ndVb fbgy3m38 ft2m32mm oq31bsqd nu34rnf1" data-tab="2" title="Channels" aria-label="Channels">
                                                <span data-icon="newsletter-outline" class="">
                                                   <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" fill="none">
                                                      <title>newsletter-outline</title>
                                                      <path fill-rule="evenodd" clip-rule="evenodd" d="M15.8301 8.63404C16.3081 8.35745 16.9198 8.52076 17.1964 8.9988C17.7077 9.88244 18 10.9086 18 12C18 13.0914 17.7077 14.1176 17.1964 15.0012C16.9198 15.4792 16.3081 15.6425 15.8301 15.366C15.352 15.0894 15.1887 14.4776 15.4653 13.9996C15.8052 13.4122 16 12.7304 16 12C16 11.2696 15.8052 10.5878 15.4653 10.0004C15.1887 9.52237 15.352 8.91063 15.8301 8.63404ZM8.16995 8.63404C8.64798 8.91063 8.81129 9.52237 8.5347 10.0004C8.19484 10.5878 8 11.2696 8 12C8 12.7304 8.19484 13.4122 8.5347 13.9996C8.81129 14.4776 8.64798 15.0894 8.16995 15.366C7.69191 15.6425 7.08017 15.4792 6.80358 15.0012C6.29231 14.1176 6 13.0914 6 12C6 10.9086 6.29231 9.88244 6.80358 8.9988C7.08017 8.52076 7.69191 8.35745 8.16995 8.63404Z" fill="currentColor"></path>
                                                      <path d="M13.5 12C13.5 12.8284 12.8284 13.5 12 13.5C11.1716 13.5 10.5 12.8284 10.5 12C10.5 11.1716 11.1716 10.5 12 10.5C12.8284 10.5 13.5 11.1716 13.5 12Z" fill="currentColor"></path>
                                                      <path fill-rule="evenodd" clip-rule="evenodd" d="M5.33243 16.4826L5.09622 17.2728C4.86428 18.0487 4.62086 18.8707 4.41748 19.5825C5.12931 19.3791 5.95126 19.1357 6.72722 18.9038L7.51743 18.6676L8.24444 19.057C9.36447 19.6571 10.6412 20 12 20C16.4154 20 20 16.4154 20 12C20 7.58457 16.4154 4 12 4C7.58457 4 4 7.58457 4 12C4 13.3588 4.34295 14.6355 4.94296 15.7556L5.33243 16.4826ZM3.18 16.7C2.63 18.54 2 20.69 2 21C2 21.55 2.45 22 3 22C3.31 22 5.46 21.37 7.3 20.82C8.7 21.57 10.3 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2C6.48 2 2 6.48 2 12C2 13.7 2.43 15.3 3.18 16.7Z" fill="currentColor"></path>
                                                   </svg>
                                                </span>
                                             </div>
                                             <span class=""></span>
                                          </div>
                                          <div class="_3OtEr">
                                             <div aria-disabled="false" role="button" tabindex="0" class="_3ndVb fbgy3m38 ft2m32mm oq31bsqd nu34rnf1" data-tab="2" title="New chat" aria-label="New chat">
                                                <span data-icon="new-chat-outline" class="">
                                                   <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" fill="none">
                                                      <title>new-chat-outline</title>
                                                      <path d="M9.53277 12.9911H11.5086V14.9671C11.5086 15.3999 11.7634 15.8175 12.1762 15.9488C12.8608 16.1661 13.4909 15.6613 13.4909 15.009V12.9911H15.4672C15.9005 12.9911 16.3181 12.7358 16.449 12.3226C16.6659 11.6381 16.1606 11.0089 15.5086 11.0089H13.4909V9.03332C13.4909 8.60007 13.2361 8.18252 12.8233 8.05119C12.1391 7.83391 11.5086 8.33872 11.5086 8.991V11.0089H9.49088C8.83941 11.0089 8.33411 11.6381 8.55097 12.3226C8.68144 12.7358 9.09947 12.9911 9.53277 12.9911Z" fill="currentColor"></path>
                                                      <path fill-rule="evenodd" clip-rule="evenodd" d="M0.944298 5.52617L2.99998 8.84848V17.3333C2.99998 18.8061 4.19389 20 5.66665 20H19.3333C20.8061 20 22 18.8061 22 17.3333V6.66667C22 5.19391 20.8061 4 19.3333 4H1.79468C1.01126 4 0.532088 4.85997 0.944298 5.52617ZM4.99998 8.27977V17.3333C4.99998 17.7015 5.29845 18 5.66665 18H19.3333C19.7015 18 20 17.7015 20 17.3333V6.66667C20 6.29848 19.7015 6 19.3333 6H3.58937L4.99998 8.27977Z" fill="currentColor"></path>
                                                   </svg>
                                                </span>
                                             </div>
                                             <span class=""></span>
                                          </div>
                                          <span></span>
                                          <div class="_3OtEr">
                                             <div aria-disabled="false" role="button" tabindex="0" class="_3ndVb fbgy3m38 ft2m32mm oq31bsqd nu34rnf1" data-tab="2" title="Menu" aria-label="Menu">
                                                <span data-icon="menu" class="">
                                                   <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                      <title>menu</title>
                                                      <path fill="currentColor" d="M12,7c1.104,0,2-0.896,2-2c0-1.105-0.895-2-2-2c-1.104,0-2,0.894-2,2 C10,6.105,10.895,7,12,7z M12,9c-1.104,0-2,0.894-2,2c0,1.104,0.895,2,2,2c1.104,0,2-0.896,2-2C13.999,9.895,13.104,9,12,9z M12,15 c-1.104,0-2,0.894-2,2c0,1.104,0.895,2,2,2c1.104,0,2-0.896,2-2C13.999,15.894,13.104,15,12,15z"></path>
                                                   </svg>
                                                </span>
                                             </div>
                                             <span class=""></span>
                                          </div>
                                       </span>
                                    </div> -->
                                </div>
                            </header>
                            <div id="side" class="k8VZe">
                                <div tabindex="-1" class="_3gYev">
                                   <div class="_1s7Pa _3wQ5i o7fBL" id="search_mblock">
                                      <div></div>
                                      <div class="_1EUay">
                                         <button class="opCKJ _28iyj" aria-label="Search or start new chat" tabindex="-1">
                                            <div class="_3xdht _2hW8J">
                                               <span data-icon="back" class="">
                                                  <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                     <title>back</title>
                                                     <path fill="currentColor" d="M12,4l1.4,1.4L7.8,11H20v2H7.8l5.6,5.6L12,20l-8-8L12,4z"></path>
                                                  </svg>
                                               </span>
                                            </div>
                                            <div class="_3xdht _1ZD3q">
                                               <span data-icon="search" class="">
                                                  <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                     <title>search</title>
                                                     <path fill="currentColor" d="M15.009,13.805h-0.636l-0.22-0.219c0.781-0.911,1.256-2.092,1.256-3.386 c0-2.876-2.332-5.207-5.207-5.207c-2.876,0-5.208,2.331-5.208,5.207s2.331,5.208,5.208,5.208c1.293,0,2.474-0.474,3.385-1.255 l0.221,0.22v0.635l4.004,3.999l1.194-1.195L15.009,13.805z M10.201,13.805c-1.991,0-3.605-1.614-3.605-3.605 s1.614-3.605,3.605-3.605s3.605,1.614,3.605,3.605S12.192,13.805,10.201,13.805z"></path>
                                                  </svg>
                                               </span>
                                            </div>
                                         </button>
                                         <span class=""></span>
                                         <div class="_3sHED" id="search_block">Search or start new chat</div>
                                         <div class="_2vDPL">
                                            <div class="g0rxnol2 ln8gz9je lexical-rich-text-input">
                                               <div class="to2l77zo gfz4du6o ag5g9lrv bze30y65 kao4egtt qh0vvdkp" oninput="javascript:search_contacts();" style="min-height: 1.47em; user-select: text; white-space: pre-wrap; word-break: break-word;" contenteditable="true" role="textbox" title="Search input textbox" id="search_text_box" tabindex="3" data-tab="3" data-lexical-editor="true"></div>
                                               <div class="lhggkp7q qq0sjtgm jxacihee c3x5l3r8 b9fczbqn t35qvd06 m62443ks rkxvyd19 c5h0bzs2 bze30y65 kao4egtt"></div>
                                            </div>
                                         </div>
                                      </div>
                                      <button data-tab="4" aria-label="Chat filters menu" aria-pressed="false" title="Chat filters menu" class="tt8xd2xn bugiwsl0 mpdn4nr2 fooq7fky">
                                         <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 ac2vgrno sap93d0t gndfcl4n ekdr8vow dhq51u3o s4k44ver g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb">
                                            <span data-icon="filter" class="">
                                               <svg viewBox="0 0 24 24" height="20" width="20" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                  <title>filter</title>
                                                  <path fill="currentColor" d="M10,18.1h4v-2h-4V18.1z M3,6.1v2h18v-2H3z M6,13.1h12v-2H6V13.1z"></path>
                                               </svg>
                                            </span>
                                         </div>
                                      </button>
                                   </div>
                                </div>
                                <span class="_3P5VY"></span>
                                <span></span>
                                <div id="g0rxnol2 _3fGK2" class="g0rxnol2 _3fGK2">
                                    <div tabindex="-1" class="" data-tab="4">
                                       <div tabindex="-1" style="pointer-events: auto;">
                                            <div aria-label="Chat list" class="_3YS_f _2A1R8" id="chat_contact_list" role="grid" aria-rowcount="279">
                                            </div>
                                       </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="_2Ts6i _2xAQV">
                            <div class="_64p9P" id="blank_page">
                               <div class="_1135V">
                                  <div class="_3SOOk" style="opacity: 1;">
                                     <span data-icon="intro-md-beta-logo-light" class="_3PwsU">
                                        <svg viewBox="0 0 303 172" width="360" preserveAspectRatio="xMidYMid meet" class="" fill="none">
                                           <title>intro-md-beta-logo-light</title>
                                           <path fill-rule="evenodd" clip-rule="evenodd" d="M229.565 160.229C262.212 149.245 286.931 118.241 283.39 73.4194C278.009 5.31929 212.365 -11.5738 171.472 8.48673C115.998 35.6999 108.972 40.1612 69.2388 40.1612C39.645 40.1612 9.51318 54.4147 5.7467 92.952C3.0166 120.885 13.9985 145.267 54.6373 157.716C128.599 180.373 198.017 170.844 229.565 160.229Z" fill="#DAF7F3"></path>
                                           <path fill-rule="evenodd" clip-rule="evenodd" d="M131.589 68.9422C131.593 68.9422 131.596 68.9422 131.599 68.9422C137.86 68.9422 142.935 63.6787 142.935 57.1859C142.935 50.6931 137.86 45.4297 131.599 45.4297C126.518 45.4297 122.218 48.8958 120.777 53.6723C120.022 53.4096 119.213 53.2672 118.373 53.2672C114.199 53.2672 110.815 56.7762 110.815 61.1047C110.815 65.4332 114.199 68.9422 118.373 68.9422C118.377 68.9422 118.381 68.9422 118.386 68.9422H131.589Z" fill="white"></path>
                                           <path fill-rule="evenodd" clip-rule="evenodd" d="M105.682 128.716C109.186 128.716 112.026 125.908 112.026 122.446C112.026 118.983 109.186 116.176 105.682 116.176C104.526 116.176 103.442 116.481 102.509 117.015L102.509 116.959C102.509 110.467 97.1831 105.203 90.6129 105.203C85.3224 105.203 80.8385 108.616 79.2925 113.335C78.6052 113.143 77.88 113.041 77.1304 113.041C72.7503 113.041 69.1995 116.55 69.1995 120.878C69.1995 125.207 72.7503 128.716 77.1304 128.716C77.1341 128.716 77.1379 128.716 77.1416 128.716H105.682L105.682 128.716Z" fill="white"></path>
                                           <rect x="0.445307" y="0.549558" width="50.5797" height="100.068" rx="7.5" transform="matrix(0.994522 0.104528 -0.103907 0.994587 10.5547 41.6171)" fill="#42CBA5" stroke="#316474"></rect>
                                           <rect x="0.445307" y="0.549558" width="50.4027" height="99.7216" rx="7.5" transform="matrix(0.994522 0.104528 -0.103907 0.994587 10.9258 37.9564)" fill="white" stroke="#316474"></rect>
                                           <path d="M57.1609 51.7354L48.5917 133.759C48.2761 136.78 45.5713 138.972 42.5503 138.654L9.58089 135.189C6.55997 134.871 4.36688 132.165 4.68251 129.144L13.2517 47.1204C13.5674 44.0992 16.2722 41.9075 19.2931 42.2251L24.5519 42.7778L47.0037 45.1376L52.2625 45.6903C55.2835 46.0078 57.4765 48.7143 57.1609 51.7354Z" fill="#EEFEFA" stroke="#316474"></path>
                                           <path d="M26.2009 102.937C27.0633 103.019 27.9323 103.119 28.8023 103.21C29.0402 101.032 29.2706 98.8437 29.4916 96.6638L26.8817 96.39C26.6438 98.5681 26.4049 100.755 26.2009 102.937ZM23.4704 93.3294L25.7392 91.4955L27.5774 93.7603L28.7118 92.8434L26.8736 90.5775L29.1434 88.7438L28.2248 87.6114L25.955 89.4452L24.1179 87.1806L22.9824 88.0974L24.8207 90.3621L22.5508 92.197L23.4704 93.3294ZM22.6545 98.6148C22.5261 99.9153 22.3893 101.215 22.244 102.514C23.1206 102.623 23.9924 102.697 24.8699 102.798C25.0164 101.488 25.1451 100.184 25.2831 98.8734C24.4047 98.7813 23.5298 98.6551 22.6545 98.6148ZM39.502 89.7779C38.9965 94.579 38.4833 99.3707 37.9862 104.174C38.8656 104.257 39.7337 104.366 40.614 104.441C41.1101 99.6473 41.6138 94.8633 42.1271 90.0705C41.2625 89.9282 40.3796 89.8786 39.502 89.7779ZM35.2378 92.4459C34.8492 96.2179 34.4351 99.9873 34.0551 103.76C34.925 103.851 35.7959 103.934 36.6564 104.033C37.1028 100.121 37.482 96.1922 37.9113 92.2783C37.0562 92.1284 36.18 92.0966 35.3221 91.9722C35.2812 92.1276 35.253 92.286 35.2378 92.4459ZM31.1061 94.1821C31.0635 94.341 31.0456 94.511 31.0286 94.6726C30.7324 97.5678 30.4115 100.452 30.1238 103.348L32.7336 103.622C32.8582 102.602 32.9479 101.587 33.0639 100.567C33.2611 98.5305 33.5188 96.4921 33.6905 94.4522C32.8281 94.3712 31.9666 94.2811 31.1061 94.1821Z" fill="#316474"></path>
                                           <path d="M17.892 48.4889C17.7988 49.3842 18.4576 50.1945 19.3597 50.2923C20.2665 50.3906 21.0855 49.7332 21.1792 48.8333C21.2724 47.938 20.6136 47.1277 19.7115 47.0299C18.8047 46.9316 17.9857 47.5889 17.892 48.4889Z" fill="white" stroke="#316474"></path>
                                           <path d="M231.807 136.678L197.944 139.04C197.65 139.06 197.404 139.02 197.249 138.96C197.208 138.945 197.179 138.93 197.16 138.918L196.456 128.876C196.474 128.862 196.5 128.843 196.538 128.822C196.683 128.741 196.921 128.668 197.215 128.647L231.078 126.285C231.372 126.265 231.618 126.305 231.773 126.365C231.814 126.381 231.842 126.395 231.861 126.407L232.566 136.449C232.548 136.463 232.522 136.482 232.484 136.503C232.339 136.584 232.101 136.658 231.807 136.678Z" fill="white" stroke="#316474"></path>
                                           <path d="M283.734 125.679L144.864 135.363C141.994 135.563 139.493 133.4 139.293 130.54L133.059 41.6349C132.858 38.7751 135.031 36.2858 137.903 36.0856L276.773 26.4008C279.647 26.2005 282.144 28.364 282.345 31.2238L288.578 120.129C288.779 122.989 286.607 125.478 283.734 125.679Z" fill="white"></path>
                                           <path d="M144.864 135.363C141.994 135.563 139.493 133.4 139.293 130.54L133.059 41.6349C132.858 38.7751 135.031 36.2858 137.903 36.0856L276.773 26.4008C279.647 26.2004 282.144 28.364 282.345 31.2238L288.578 120.129C288.779 122.989 286.607 125.478 283.734 125.679" stroke="#316474"></path>
                                           <path d="M278.565 121.405L148.68 130.463C146.256 130.632 144.174 128.861 144.012 126.55L138.343 45.695C138.181 43.3846 139.994 41.3414 142.419 41.1723L272.304 32.1142C274.731 31.945 276.81 33.7166 276.972 36.0271L282.641 116.882C282.803 119.193 280.992 121.236 278.565 121.405Z" fill="#EEFEFA" stroke="#316474"></path>
                                           <path d="M230.198 129.97L298.691 125.193L299.111 131.189C299.166 131.97 299.013 132.667 298.748 133.161C298.478 133.661 298.137 133.887 297.825 133.909L132.794 145.418C132.482 145.44 132.113 145.263 131.777 144.805C131.445 144.353 131.196 143.684 131.141 142.903L130.721 136.907L199.215 132.131C199.476 132.921 199.867 133.614 200.357 134.129C200.929 134.729 201.665 135.115 202.482 135.058L227.371 133.322C228.188 133.265 228.862 132.782 229.345 132.108C229.758 131.531 230.05 130.79 230.198 129.97Z" fill="#42CBA5" stroke="#316474"></path>
                                           <path d="M230.367 129.051L300.275 124.175L300.533 127.851C300.591 128.681 299.964 129.403 299.13 129.461L130.858 141.196C130.025 141.254 129.303 140.627 129.245 139.797L128.987 136.121L198.896 131.245C199.485 132.391 200.709 133.147 202.084 133.051L227.462 131.281C228.836 131.185 229.943 130.268 230.367 129.051Z" fill="white" stroke="#316474"></path>
                                           <ellipse rx="15.9969" ry="15.9971" transform="matrix(0.997577 -0.0695704 0.0699429 0.997551 210.659 83.553)" fill="#42CBA5" stroke="#316474"></ellipse>
                                           <path d="M208.184 87.1094L204.777 84.3593C204.777 84.359 204.776 84.3587 204.776 84.3583C203.957 83.6906 202.744 83.8012 202.061 84.6073C201.374 85.4191 201.486 86.6265 202.31 87.2997L202.312 87.3011L207.389 91.4116C207.389 91.4119 207.389 91.4121 207.389 91.4124C208.278 92.1372 209.611 91.9373 210.242 90.9795L218.283 78.77C218.868 77.8813 218.608 76.6968 217.71 76.127C216.817 75.5606 215.624 75.8109 215.043 76.6939L208.184 87.1094Z" fill="white" stroke="#316474"></path>
                                        </svg>
                                     </span>
                                  </div>
                                  <div class="_2v9n-" style="opacity: 1;">
                                     <div class="_3RpB9">
                                        <h1>InvesQ WhatsApp Business Account</h1>
                                     </div>
                                  </div>
                                  <div class="ubfBJ">
                                     <span data-icon="lock-small" class="">
                                        <svg viewBox="0 0 10 12" height="12" width="10" preserveAspectRatio="xMidYMid meet" class="" version="1.1">
                                           <title>lock-small</title>
                                           <path d="M5.00847986,1.6 C6.38255462,1.6 7.50937014,2.67435859 7.5940156,4.02703389 L7.59911976,4.1906399 L7.599,5.462 L7.75719976,5.46214385 C8.34167974,5.46214385 8.81591972,5.94158383 8.81591972,6.53126381 L8.81591972,9.8834238 C8.81591972,10.4731038 8.34167974,10.9525438 7.75719976,10.9525438 L2.25767996,10.9525438 C1.67527998,10.9525438 1.2,10.4731038 1.2,9.8834238 L1.2,6.53126381 C1.2,5.94158383 1.67423998,5.46214385 2.25767996,5.46214385 L2.416,5.462 L2.41679995,4.1906399 C2.41679995,2.81636129 3.49135449,1.68973395 4.84478101,1.60510326 L5.00847986,1.6 Z M5.00847986,2.84799995 C4.31163824,2.84799995 3.73624912,3.38200845 3.6709675,4.06160439 L3.6647999,4.1906399 L3.663,5.462 L6.35,5.462 L6.35111981,4.1906399 C6.35111981,3.53817142 5.88169076,2.99180999 5.26310845,2.87228506 L5.13749818,2.85416626 L5.00847986,2.84799995 Z" fill="currentColor"></path>
                                        </svg>
                                     </span>
                                     Your personal messages are end-to-end encrypted
                                  </div>
                               </div>
                            </div>
                            <div id="main" class="_2Ex_b hide">
                               <div class="lhggkp7q qq0sjtgm tkdu00h0 ln8gz9je ppled2lx tbmiozwh fq1kqmrp shnvsdv4" data-asset-chat-background-dark="true" style="opacity: 0.4;"></div>
                               <header class="AmmtE">
                                  <div class="_2pr2H" title="Profile Details" role="button">
                                     <div class="g0rxnol2 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb" style="height: 40px; width: 40px;">
                                        <div class="lhggkp7q qq0sjtgm tkdu00h0 p357zi0d gndfcl4n ac2vgrno ln8gz9je ppled2lx bmttxqfw ban5wmpu">
                                           <span data-icon="default-user" class="">
                                              <svg viewBox="0 0 212 212" height="212" width="212" preserveAspectRatio="xMidYMid meet" class="ln8gz9je ppled2lx" version="1.1" x="0px" y="0px" enable-background="new 0 0 212 212">
                                                 <title id=" "></title>
                                                 <path fill="#DFE5E7" class="background" d="M106.251,0.5C164.653,0.5,212,47.846,212,106.25S164.653,212,106.25,212C47.846,212,0.5,164.654,0.5,106.25 S47.846,0.5,106.251,0.5z"></path>
                                                 <g>
                                                    <path fill="#FFFFFF" class="primary" d="M173.561,171.615c-0.601-0.915-1.287-1.907-2.065-2.955c-0.777-1.049-1.645-2.155-2.608-3.299 c-0.964-1.144-2.024-2.326-3.184-3.527c-1.741-1.802-3.71-3.646-5.924-5.47c-2.952-2.431-6.339-4.824-10.204-7.026 c-1.877-1.07-3.873-2.092-5.98-3.055c-0.062-0.028-0.118-0.059-0.18-0.087c-9.792-4.44-22.106-7.529-37.416-7.529 s-27.624,3.089-37.416,7.529c-0.338,0.153-0.653,0.318-0.985,0.474c-1.431,0.674-2.806,1.376-4.128,2.101 c-0.716,0.393-1.417,0.792-2.101,1.197c-3.421,2.027-6.475,4.191-9.15,6.395c-2.213,1.823-4.182,3.668-5.924,5.47 c-1.161,1.201-2.22,2.384-3.184,3.527c-0.964,1.144-1.832,2.25-2.609,3.299c-0.778,1.049-1.464,2.04-2.065,2.955 c-0.557,0.848-1.033,1.622-1.447,2.324c-0.033,0.056-0.073,0.119-0.104,0.174c-0.435,0.744-0.79,1.392-1.07,1.926 c-0.559,1.068-0.818,1.678-0.818,1.678v0.398c18.285,17.927,43.322,28.985,70.945,28.985c27.678,0,52.761-11.103,71.055-29.095 v-0.289c0,0-0.619-1.45-1.992-3.778C174.594,173.238,174.117,172.463,173.561,171.615z"></path>
                                                    <path fill="#FFFFFF" class="primary" d="M106.002,125.5c2.645,0,5.212-0.253,7.68-0.737c1.234-0.242,2.443-0.542,3.624-0.896 c1.772-0.532,3.482-1.188,5.12-1.958c2.184-1.027,4.242-2.258,6.15-3.67c2.863-2.119,5.39-4.646,7.509-7.509 c0.706-0.954,1.367-1.945,1.98-2.971c0.919-1.539,1.729-3.155,2.422-4.84c0.462-1.123,0.872-2.277,1.226-3.458 c0.177-0.591,0.341-1.188,0.49-1.792c0.299-1.208,0.542-2.443,0.725-3.701c0.275-1.887,0.417-3.827,0.417-5.811 c0-1.984-0.142-3.925-0.417-5.811c-0.184-1.258-0.426-2.493-0.725-3.701c-0.15-0.604-0.313-1.202-0.49-1.793 c-0.354-1.181-0.764-2.335-1.226-3.458c-0.693-1.685-1.504-3.301-2.422-4.84c-0.613-1.026-1.274-2.017-1.98-2.971 c-2.119-2.863-4.646-5.39-7.509-7.509c-1.909-1.412-3.966-2.643-6.15-3.67c-1.638-0.77-3.348-1.426-5.12-1.958 c-1.181-0.355-2.39-0.655-3.624-0.896c-2.468-0.484-5.035-0.737-7.68-0.737c-21.162,0-37.345,16.183-37.345,37.345 C68.657,109.317,84.84,125.5,106.002,125.5z"></path>
                                                 </g>
                                              </svg>
                                           </span>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="_2au8k" role="button">
                                     <div class="_6u0RM">
                                        <div class="_3W2ap">
                                           <div class="Mk0Bp _30scZ"><span dir="auto" aria-label="" style="min-height: 0px;" class="ggj6brxn gfz4du6o r7fjleex g0rxnol2 lhj4utae le5p0ye3 l7jjieqr _11JPr" id="head-title"></span></div>
                                        </div>
                                     </div>
                                  </div>
                                  <div class="_1VwoK">
                                     <div class="_1sPvB _2XdMx">
                                        <div class="_3OtEr">
                                           <div aria-disabled="false" role="button" tabindex="0" class="_3ndVb fbgy3m38 ft2m32mm oq31bsqd nu34rnf1" data-tab="6" title="Search…" aria-label="Search…">
                                              <span data-icon="search-alt" class="">
                                                 <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                    <title>search-alt</title>
                                                    <path fill="currentColor" d="M15.9,14.3H15L14.7,14c1-1.1,1.6-2.7,1.6-4.3c0-3.7-3-6.7-6.7-6.7S3,6,3,9.7 s3,6.7,6.7,6.7c1.6,0,3.2-0.6,4.3-1.6l0.3,0.3v0.8l5.1,5.1l1.5-1.5L15.9,14.3z M9.7,14.3c-2.6,0-4.6-2.1-4.6-4.6s2.1-4.6,4.6-4.6 s4.6,2.1,4.6,4.6S12.3,14.3,9.7,14.3z"></path>
                                                 </svg>
                                              </span>
                                           </div>
                                           <span class=""></span>
                                        </div>
                                        <div class="_3vsRF">
                                           <div class="_3OtEr">
                                              <div aria-disabled="false" role="button" tabindex="0" class="_3ndVb fbgy3m38 ft2m32mm oq31bsqd nu34rnf1" data-tab="6" title="Menu" aria-label="Menu">
                                                 <span data-icon="menu" class="kiiy14zj">
                                                    <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                       <title>menu</title>
                                                       <path fill="currentColor" d="M12,7c1.104,0,2-0.896,2-2c0-1.105-0.895-2-2-2c-1.104,0-2,0.894-2,2 C10,6.105,10.895,7,12,7z M12,9c-1.104,0-2,0.894-2,2c0,1.104,0.895,2,2,2c1.104,0,2-0.896,2-2C13.999,9.895,13.104,9,12,9z M12,15 c-1.104,0-2,0.894-2,2c0,1.104,0.895,2,2,2c1.104,0,2-0.896,2-2C13.999,15.894,13.104,15,12,15z"></path>
                                                    </svg>
                                                 </span>
                                              </div>
                                              <span class=""></span>
                                           </div>
                                        </div>
                                     </div>
                                  </div>
                               </header>
                               <span class="nfki698u tvf2evcx oq44ahr5 lb5m6g5c n8n2xqzm"></span>
                               <div class="_3B19s">
                                  <div class="_3cjY2 copyable-area">
                                     <span class=""></span>
                                     <div class="pboYv"><span class=""></span></div>
                                     <input type="hidden" name="txt_profile_name" id="txt_profile_name" value="">
                                     <input type="hidden" name="txt_phone_numer" id="txt_phone_numer" value="">
                                     <div class="_5kRIK" id="real-time-chat" tabindex="0">
                                     </div>
                                  </div>
                               </div>
                               <div style="height: 0px;" class="tvf2evcx oq44ahr5 lb5m6g5c e3u7tipa"></div>
                               <footer class="_3E8Fg">
                                  <div class="_2lSWV _3cjY2 copyable-area">
                                     <div class="_4r9rJ">
                                        <span class=""></span>
                                        <span class="">
                                           <div class="_2lryq">
                                              <div class="_2xy_p _1bAtO">
                                                 <div data-state="closed" class="g0rxnol2 p357zi0d d1pdhp1p rj4tx0cq cx8fzybs bugiwsl0 fooq7fky fyy3ld6e">
                                                    <button tabindex="-1" class="lhggkp7q mvj9yovn f804f6gw fyy3ld6e svlsagor dntxsmpk ixn6u0rb s2vc4xk1 o0wkt7aw t1844p82 esbo3we0 qizq0yyl axi1ht8l eg0stril" aria-label="Close panel">
                                                       <div class="b9l0eqez ojci89ib inogquss akljc1zx">
                                                          <span data-icon="x" class="">
                                                             <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" fill="currentColor" enable-background="new 0 0 24 24">
                                                                <title>x</title>
                                                                <path d="M19.6004 17.2L14.3004 11.9L19.6004 6.60005L17.8004 4.80005L12.5004 10.2L7.20039 4.90005L5.40039 6.60005L10.7004 11.9L5.40039 17.2L7.20039 19L12.5004 13.7L17.8004 19L19.6004 17.2Z"></path>
                                                             </svg>
                                                          </span>
                                                       </div>
                                                    </button>
                                                    <button tabindex="-1" class="lhggkp7q mvj9yovn f804f6gw fyy3ld6e svlsagor dntxsmpk ixn6u0rb s2vc4xk1 o0wkt7aw t1844p82 esbo3we0 qizq0yyl b9fczbqn oybnjv0e" aria-label="Open emojis panel" id="emoji_area" data-tab="10" style="transform: translateX(0px);">
                                                       <div class="">
                                                          <span data-icon="smiley" class="">
                                                             <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="ekdr8vow dhq51u3o" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                                <title>smiley</title>
                                                                <path fill="currentColor" d="M9.153,11.603c0.795,0,1.439-0.879,1.439-1.962S9.948,7.679,9.153,7.679 S7.714,8.558,7.714,9.641S8.358,11.603,9.153,11.603z M5.949,12.965c-0.026-0.307-0.131,5.218,6.063,5.551 c6.066-0.25,6.066-5.551,6.066-5.551C12,14.381,5.949,12.965,5.949,12.965z M17.312,14.073c0,0-0.669,1.959-5.051,1.959 c-3.505,0-5.388-1.164-5.607-1.959C6.654,14.073,12.566,15.128,17.312,14.073z M11.804,1.011c-6.195,0-10.826,5.022-10.826,11.217 s4.826,10.761,11.021,10.761S23.02,18.423,23.02,12.228C23.021,6.033,17.999,1.011,11.804,1.011z M12,21.354 c-5.273,0-9.381-3.886-9.381-9.159s3.942-9.548,9.215-9.548s9.548,4.275,9.548,9.548C21.381,17.467,17.273,21.354,12,21.354z  M15.108,11.603c0.795,0,1.439-0.879,1.439-1.962s-0.644-1.962-1.439-1.962s-1.439,0.879-1.439,1.962S14.313,11.603,15.108,11.603z"></path>
                                                             </svg>
                                                          </span>
                                                       </div>
                                                    </button>
                                                    <button tabindex="-1" class="lhggkp7q mvj9yovn f804f6gw fyy3ld6e svlsagor dntxsmpk ixn6u0rb s2vc4xk1 o0wkt7aw t1844p82 esbo3we0 qizq0yyl axi1ht8l oybnjv0e" aria-label="Open gif panel" style="transform: translateX(0px);">
                                                       <div class="">
                                                          <span data-icon="gif" class="">
                                                             <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="ekdr8vow dhq51u3o" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                                <title>gif</title>
                                                                <path fill="currentColor" d="M13.177,12.013l-0.001-0.125c0-0.138,0-0.285,0-0.541c0-0.256,0-0.37,0-0.512c0-0.464,0-0.827-0.002-1.178 c-0.002-0.336-0.237-0.628-0.557-0.7c-0.345-0.077-0.689,0.084-0.826,0.4c-0.05,0.115-0.072,0.253-0.073,0.403 c-0.003,1.065-0.003,1.917-0.002,3.834c0,0.326,0,0.326,0,0.653c0,0.074,0.003,0.136,0.009,0.195 c0.032,0.302,0.272,0.562,0.57,0.619c0.477,0.091,0.878-0.242,0.881-0.734c0.002-0.454,0.003-0.817,0.002-1.633 C13.178,12.353,13.177,12.202,13.177,12.013z M9.967,11.477c-0.492-0.014-1.001-0.014-1.651-0.003 c-0.263,0.005-0.498,0.215-0.565,0.48c-0.07,0.276,0.037,0.561,0.276,0.7c0.108,0.062,0.243,0.099,0.372,0.104 c0.179,0.007,0.32,0.008,0.649,0.005c0.057,0,0.1-0.001,0.137-0.001c0,0.028,0,0.061,0,0.102c-0.001,0.28-0.001,0.396,0.003,0.546 c0.001,0.044-0.006,0.055-0.047,0.081c-0.242,0.15-0.518,0.235-0.857,0.275c-0.767,0.091-1.466-0.311-1.745-1.006 c-0.134-0.333-0.17-0.69-0.117-1.08c0.122-0.903,0.951-1.535,1.847-1.41c0.319,0.044,0.616,0.169,0.917,0.376 c0.196,0.135,0.401,0.184,0.615,0.131c0.292-0.072,0.482-0.269,0.541-0.562c0.063-0.315-0.057-0.579-0.331-0.766 C9.222,8.907,8.31,8.755,7.327,8.967C5.318,9.4,4.349,11.504,5.154,13.345c0.483,1.105,1.389,1.685,2.658,1.771 c0.803,0.054,1.561-0.143,2.279-0.579c0.318-0.193,0.498-0.461,0.508-0.803c0.014-0.52,0.015-1.046,0.001-1.578 C10.591,11.794,10.31,11.487,9.967,11.477z M18,4.25H6C3.377,4.25,1.25,6.377,1.25,9v6c0,2.623,2.127,4.75,4.75,4.75h12 c2.623,0,4.75-2.127,4.75-4.75V9C22.75,6.377,20.623,4.25,18,4.25z M21.25,15c0,1.795-1.455,3.25-3.25,3.25H6 c-1.795,0-3.25-1.455-3.25-3.25V9c0-1.795,1.455-3.25,3.25-3.25h12c1.795,0,3.25,1.455,3.25,3.25V15z M18.381,8.982 c-0.856-0.001-1.541-0.001-3.081,0c-0.544,0-0.837,0.294-0.837,0.839c0,0.707,0,1.273,0,2.546c0,0.347,0,0.347,0,0.694 c0,0.139,0,0.139,0,0.277c0,0.486,0,0.701,0,0.971c0,0.293,0.124,0.525,0.368,0.669c0.496,0.292,1.076-0.059,1.086-0.651 c0.005-0.285,0.006-0.532,0.004-1.013l0-0.045c-0.001-0.23-0.001-0.332-0.001-0.46v-0.052h0.044c0.162,0,0.292,0,0.583,0 c0.235,0,0.235,0,0.469,0c0.414,0,0.739,0,1.053-0.001c0.312-0.001,0.567-0.187,0.655-0.478c0.09-0.298-0.012-0.607-0.271-0.757 c-0.133-0.077-0.304-0.12-0.468-0.122c-0.403-0.006-0.748-0.007-1.436-0.006l-0.05,0c-0.262,0.001-0.378,0.001-0.523,0.001h-0.047 v-1.051h0.047c0.197,0,0.354,0,0.708,0c0.256,0,0.256,0,0.512,0c0.483,0,0.857,0,1.22-0.001c0.458-0.001,0.768-0.353,0.702-0.799 C19.065,9.205,18.768,8.983,18.381,8.982z"></path>
                                                             </svg>
                                                          </span>
                                                       </div>
                                                    </button>
                                                    <button tabindex="-1" class="lhggkp7q mvj9yovn f804f6gw fyy3ld6e svlsagor dntxsmpk ixn6u0rb s2vc4xk1 o0wkt7aw t1844p82 esbo3we0 qizq0yyl axi1ht8l oybnjv0e" aria-label="Open sticker panel" style="transform: translateX(0px);">
                                                       <div class="">
                                                          <span data-icon="sticker" class="">
                                                             <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="ekdr8vow dhq51u3o" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                                <title>sticker</title>
                                                                <path fill="currentColor" d="M21.799,10.183c-0.002-0.184-0.003-0.373-0.008-0.548c-0.02-0.768-0.065-1.348-0.173-1.939 c-0.124-0.682-0.328-1.296-0.624-1.87c-0.301-0.587-0.695-1.124-1.171-1.594c-0.473-0.469-1.016-0.859-1.614-1.159 c-0.576-0.291-1.196-0.493-1.887-0.615c-0.59-0.106-1.174-0.15-1.961-0.171c-0.318-0.008-3.607-0.012-4.631,0 c-0.798,0.02-1.383,0.064-1.975,0.17C7.066,2.58,6.446,2.781,5.867,3.073c-0.596,0.299-1.139,0.69-1.614,1.16 C3.78,4.7,3.386,5.236,3.082,5.826C2.788,6.398,2.584,7.012,2.459,7.694C2.352,8.285,2.307,8.88,2.286,9.635 C2.278,9.912,2.27,12.517,2.27,12.517c0,0.52,0.008,1.647,0.016,1.925c0.02,0.755,0.066,1.349,0.172,1.938 c0.126,0.687,0.33,1.3,0.624,1.871c0.303,0.59,0.698,1.126,1.173,1.595c0.473,0.469,1.017,0.859,1.614,1.159 c0.578,0.291,1.197,0.492,1.887,0.615c0.085,0.015,0.171,0.029,0.259,0.041c0.479,0.068,0.833,0.087,1.633,0.108 c0.035,0.001,2.118-0.024,2.578-0.035c1.667-0.04,3.261-0.684,4.487-1.811c1.128-1.038,2.129-1.972,2.928-2.737 c1.242-1.19,1.99-2.806,2.097-4.528l0.066-1.052c0.001-0.296,0.001-0.499,0.001-0.668C21.806,10.915,21.8,10.2,21.799,10.183z  M18.604,16.103c-0.79,0.757-1.784,1.684-2.906,2.716c-0.588,0.541-1.292,0.919-2.044,1.154c0.051-0.143,0.116-0.276,0.145-0.433 c0.042-0.234,0.06-0.461,0.067-0.74c0.003-0.105,0.009-0.789,0.009-0.789c0.013-0.483,0.042-0.865,0.107-1.22 c0.069-0.379,0.179-0.709,0.336-1.016c0.16-0.311,0.369-0.595,0.621-0.844c0.254-0.252,0.542-0.458,0.859-0.617 c0.314-0.158,0.65-0.268,1.037-0.337c0.359-0.064,0.733-0.093,1.253-0.106c0,0,0.383,0.001,0.701-0.003 c0.301-0.008,0.523-0.025,0.755-0.066c0.186-0.034,0.348-0.105,0.515-0.169C19.806,14.568,19.311,15.425,18.604,16.103z  M20.267,11.346c-0.028,0.15-0.063,0.263-0.111,0.356c-0.06,0.116-0.128,0.211-0.208,0.29c-0.088,0.087-0.187,0.158-0.296,0.213 s-0.228,0.094-0.371,0.119c-0.141,0.025-0.298,0.037-0.52,0.043c-0.309,0.004-0.687,0.004-0.687,0.004 c-0.613,0.016-1.053,0.049-1.502,0.129c-0.527,0.094-1.002,0.249-1.447,0.473c-0.457,0.229-0.875,0.529-1.241,0.891 c-0.363,0.358-0.667,0.771-0.9,1.224C12.757,15.53,12.6,16,12.505,16.522c-0.081,0.447-0.116,0.895-0.131,1.461 c0,0-0.006,0.684-0.008,0.777c-0.006,0.208-0.018,0.37-0.043,0.511c-0.025,0.136-0.063,0.251-0.117,0.356 c-0.056,0.108-0.127,0.206-0.213,0.291c-0.088,0.087-0.187,0.158-0.296,0.213c-0.072,0.036-0.168,0.063-0.37,0.098 c-0.027,0.005-0.25,0.027-0.448,0.031c-0.021,0-1.157,0.01-1.192,0.009c-0.742-0.019-1.263-0.046-1.668-0.126 c-0.551-0.098-1.031-0.254-1.477-0.479c-0.457-0.229-0.871-0.527-1.233-0.885c-0.363-0.358-0.663-0.766-0.894-1.215 c-0.225-0.436-0.382-0.909-0.482-1.453c-0.09-0.495-0.13-1.025-0.149-1.71c-0.007-0.266-0.011-0.543-0.012-0.847 C3.769,13.262,3.777,9.94,3.784,9.675c0.02-0.685,0.061-1.214,0.151-1.712c0.098-0.54,0.256-1.012,0.481-1.45 C4.647,6.064,4.946,5.657,5.308,5.3c0.363-0.36,0.777-0.657,1.233-0.886c0.447-0.225,0.927-0.382,1.477-0.479 c0.503-0.09,1.022-0.129,1.74-0.149c1.008-0.012,4.26-0.008,4.561,0c0.717,0.019,1.236,0.058,1.737,0.148 c0.552,0.098,1.032,0.254,1.476,0.478c0.458,0.23,0.872,0.527,1.234,0.885c0.364,0.359,0.663,0.766,0.892,1.213 c0.228,0.441,0.385,0.913,0.482,1.453c0.091,0.499,0.131,1.013,0.15,1.712c0.008,0.271,0.014,1.098,0.014,1.235 C20.299,11.085,20.289,11.226,20.267,11.346z"></path>
                                                             </svg>
                                                          </span>
                                                       </div>
                                                    </button>
                                                 </div>
                                                 <div class="_1OT67">
                                                    <div class="_3OtEr" id="add_mcross">
                                                       <div aria-disabled="false" role="button" tabindex="0" class="_3ndVb fbgy3m38 ft2m32mm oq31bsqd nu34rnf1" data-tab="10" title="Attach" aria-label="Attach" onclick="javascript:show_quick_buttons();">
                                                          <div class="bo8jc6qi p4t1lx4y brjalhku" id="add_cross">
                                                             <span data-icon="attach-menu-plus" class="">
                                                                <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" fill="none">
                                                                   <title>attach-menu-plus</title>
                                                                   <path fill-rule="evenodd" clip-rule="evenodd" d="M20.5 13.2501L20.5 10.7501L13.25 10.7501L13.25 3.5L10.75 3.5L10.75 10.7501L3.5 10.7501L3.5 13.2501L10.75 13.2501L10.75 20.5L13.25 20.5L13.25 13.2501L20.5 13.2501Z" fill="currentColor"></path>
                                                                </svg>
                                                             </span>
                                                          </div>
                                                       </div>
                                                       <span class="">
                                                           <div tabindex="-1" class="_2sDI2 _1b6oD hide" id="send_quick_links" role="application" style="transform-origin: left bottom 0px; transform: scale(1); opacity: 1;">
                                                               <ul class="_3bcLp">
                                                                  <div class="ocd2b0bc aa0kojfi">
                                                                     <div class="bugiwsl0 fooq7fky">
                                                                        <li tabindex="0" class="jScby Iaqxu FCS6Q _2UNQo" data-animate-dropdown-item="true" style="opacity: 1;">
                                                                           <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n ajgl1lbb lniyxyh2 fooq7fky bcfko8ch">
                                                                              <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l tw2komxm nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 ac2vgrno sap93d0t r15c9g6i oz083wsx">
                                                                                 <svg height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M2 0C0.9 0 0.01 0.9 0.01 2L0 18C0 19.1 0.89 20 1.99 20H14C15.1 20 16 19.1 16 18V6.83C16 6.3 15.79 5.79 15.41 5.42L10.58 0.59C10.21 0.21 9.7 0 9.17 0H2ZM9 6V1.5L14.5 7H10C9.45 7 9 6.55 9 6ZM4 10C3.44772 10 3 10.4477 3 11C3 11.5523 3.44772 12 4 12H12C12.5523 12 13 11.5523 13 11C13 10.4477 12.5523 10 12 10H4ZM10 15C10 14.4477 9.55228 14 9 14H4C3.44772 14 3 14.4477 3 15C3 15.5523 3.44772 16 4 16H9C9.55228 16 10 15.5523 10 15Z" fill="var(--attachment-type-documents-color)"></path>
                                                                                 </svg>
                                                                              </div>
                                                                              <span class="erpdyial tviruh8d gfz4du6o r7fjleex lhj4utae le5p0ye3">Document</span>
                                                                              <input accept="*" type="file" multiple="" style="display: none;">
                                                                           </div>
                                                                        </li>
                                                                     </div>
                                                                     <div class="bugiwsl0 fooq7fky">
                                                                        <li tabindex="0" class="jScby Iaqxu FCS6Q _2UNQo" data-animate-dropdown-item="true" style="opacity: 1;">
                                                                           <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n ajgl1lbb lniyxyh2 fooq7fky bcfko8ch">
                                                                              <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l tw2komxm nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 ac2vgrno sap93d0t r15c9g6i oz083wsx">
                                                                                 <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M20 14V2C20 0.9 19.1 0 18 0H6C4.9 0 4 0.9 4 2V14C4 15.1 4.9 16 6 16H18C19.1 16 20 15.1 20 14ZM9.4 10.53L11.03 12.71L13.61 9.49C13.81 9.24 14.19 9.24 14.39 9.49L17.35 13.19C17.61 13.52 17.38 14 16.96 14H7C6.59 14 6.35 13.53 6.6 13.2L8.6 10.53C8.8 10.27 9.2 10.27 9.4 10.53ZM0 18V5C0 4.45 0.45 4 1 4C1.55 4 2 4.45 2 5V17C2 17.55 2.45 18 3 18H15C15.55 18 16 18.45 16 19C16 19.55 15.55 20 15 20H2C0.9 20 0 19.1 0 18Z" fill="var(--attachment-type-photos-color)"></path>
                                                                                 </svg>
                                                                              </div>
                                                                              <span class="erpdyial tviruh8d gfz4du6o r7fjleex lhj4utae le5p0ye3">Photos &amp; Videos</span>
                                                                              <input accept="image/*,video/mp4,video/3gpp,video/quicktime" type="file" multiple="" style="display: none;">
                                                                           </div>
                                                                        </li>
                                                                     </div>
                                                                     <div class="bugiwsl0 fooq7fky">
                                                                        <li tabindex="0" class="jScby Iaqxu FCS6Q _2UNQo" data-animate-dropdown-item="true" style="opacity: 1;">
                                                                           <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n ajgl1lbb lniyxyh2 fooq7fky bcfko8ch">
                                                                              <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l tw2komxm nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 ac2vgrno sap93d0t r15c9g6i oz083wsx">
                                                                                 <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 4C12 6.21 10.21 8 8 8C5.79 8 4 6.21 4 4C4 1.79 5.79 0 8 0C10.21 0 12 1.79 12 4ZM0 14C0 11.34 5.33 10 8 10C10.67 10 16 11.34 16 14V15C16 15.55 15.55 16 15 16H1C0.45 16 0 15.55 0 15V14Z" fill="var(--attachment-type-contacts-color)"></path>
                                                                                 </svg>
                                                                              </div>
                                                                              <span class="erpdyial tviruh8d gfz4du6o r7fjleex lhj4utae le5p0ye3">Contact</span>
                                                                           </div>
                                                                        </li>
                                                                     </div>
                                                                     <!--<div class="bugiwsl0 fooq7fky">-->
                                                                     <!--   <li tabindex="0" class="jScby Iaqxu FCS6Q _2UNQo" data-animate-dropdown-item="true" style="opacity: 1;">-->
                                                                     <!--      <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n ajgl1lbb lniyxyh2 fooq7fky bcfko8ch">-->
                                                                     <!--         <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l tw2komxm nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 ac2vgrno sap93d0t r15c9g6i oz083wsx">-->
                                                                     <!--            <svg width="20" height="19" viewBox="0 0 20 19" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                                                                     <!--               <path d="M9.9999 13.04C8.16657 13.04 6.67479 11.5482 6.67479 9.71486C6.67479 7.88153 8.16657 6.38976 9.9999 6.38976C11.8332 6.38976 13.325 7.88153 13.325 9.71486C13.325 11.5482 11.8332 13.04 9.9999 13.04Z" fill="var(--attachment-type-camera-color)"></path>-->
                                                                     <!--               <path fill-rule="evenodd" clip-rule="evenodd" d="M14.606 1.6763C14.9347 2.23849 15.5121 2.60821 16.1634 2.60821H16.2429C18.3177 2.60821 20 4.29014 20 6.36531V14.8157C20 16.8902 18.3177 18.5725 16.2429 18.5725H3.7571C1.68226 18.5725 0 16.8902 0 14.8157V6.36531C0 4.29014 1.68226 2.60821 3.7571 2.60821H3.83661C4.48792 2.60821 5.06535 2.23849 5.39398 1.6763C5.98035 0.673833 7.06697 0 8.3126 0H11.6874C12.933 0 14.0193 0.673833 14.606 1.6763ZM9.9999 4.73333C7.25322 4.73333 5.01837 6.96818 5.01837 9.71486C5.01837 12.4615 7.25322 14.6964 9.9999 14.6964C12.7466 14.6964 14.9814 12.4615 14.9814 9.71486C14.9814 6.96818 12.7466 4.73333 9.9999 4.73333Z" fill="var(--attachment-type-camera-color)"></path>-->
                                                                     <!--            </svg>-->
                                                                     <!--         </div>-->
                                                                     <!--         <span class="erpdyial tviruh8d gfz4du6o r7fjleex lhj4utae le5p0ye3">Camera</span>-->
                                                                     <!--      </div>-->
                                                                     <!--   </li>-->
                                                                     <!--</div>-->
                                                                     <!--<div class="bugiwsl0 fooq7fky">-->
                                                                     <!--   <li tabindex="0" class="jScby Iaqxu FCS6Q _2UNQo" data-animate-dropdown-item="true" style="opacity: 1;">-->
                                                                     <!--      <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n ajgl1lbb lniyxyh2 fooq7fky bcfko8ch">-->
                                                                     <!--         <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l tw2komxm nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 ac2vgrno sap93d0t r15c9g6i oz083wsx">-->
                                                                     <!--            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                                                                     <!--               <path fill-rule="evenodd" clip-rule="evenodd" d="M0 2C0 0.895431 0.895431 0 2 0H11C12.1046 0 13 0.895431 13 2C13 3.10457 12.1046 4 11 4H2C0.89543 4 0 3.10457 0 2ZM0 8C0 6.89543 0.895431 6 2 6H14C15.1046 6 16 6.89543 16 8C16 9.10457 15.1046 10 14 10H2C0.895431 10 0 9.10457 0 8ZM2 12C0.895431 12 0 12.8954 0 14C0 15.1046 0.89543 16 2 16H8C9.10457 16 10 15.1046 10 14C10 12.8954 9.10457 12 8 12H2Z" fill="var(--attachment-type-polls-color)"></path>-->
                                                                     <!--            </svg>-->
                                                                     <!--         </div>-->
                                                                     <!--         <span class="erpdyial tviruh8d gfz4du6o r7fjleex lhj4utae le5p0ye3">Poll</span>-->
                                                                     <!--      </div>-->
                                                                     <!--   </li>-->
                                                                     <!--</div>-->
                                                                     <!--<div class="bugiwsl0 fooq7fky">-->
                                                                     <!--   <li tabindex="0" class="jScby Iaqxu FCS6Q _2UNQo" data-animate-dropdown-item="true" style="opacity: 1;">-->
                                                                     <!--      <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n ajgl1lbb lniyxyh2 fooq7fky bcfko8ch">-->
                                                                     <!--         <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l tw2komxm nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 ac2vgrno sap93d0t r15c9g6i oz083wsx">-->
                                                                     <!--            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                                                                     <!--               <path fill-rule="evenodd" clip-rule="evenodd" d="M18 23C20.7614 23 23 20.7614 23 18C23 15.2386 20.7614 13 18 13C15.2386 13 13 15.2386 13 18C13 20.7614 15.2386 23 18 23ZM17.25 15.75C17.25 15.3358 17.5858 15 18 15C18.4142 15 18.75 15.3358 18.75 15.75V17.25H20.25C20.6642 17.25 21 17.5858 21 18C21 18.4142 20.6642 18.75 20.25 18.75H18.75V20.25C18.75 20.6642 18.4142 21 18 21C17.5858 21 17.25 20.6642 17.25 20.25V18.75H15.75C15.3358 18.75 15 18.4142 15 18C15 17.5858 15.3358 17.25 15.75 17.25H17.25V15.75Z" fill="var(--attachment-type-stickers-color)"></path>-->
                                                                     <!--               <path fill-rule="evenodd" clip-rule="evenodd" d="M2 7C2 4.23858 4.23858 2 7 2H17C19.7614 2 22 4.23858 22 7V12.2547C20.8662 11.4638 19.4872 11 18 11C14.134 11 11 14.134 11 18C11 19.4872 11.4638 20.8662 12.2547 22H7C4.23858 22 2 19.7614 2 17V7ZM14 9.5L14.7812 7.78125L16.5 7L14.7812 6.21875L14 4.5L13.2188 6.21875L11.5 7L13.2188 7.78125L14 9.5ZM8 8.5L9.25 11.25L12 12.5L9.25 13.75L8 16.5L6.75 13.75L4 12.5L6.75 11.25L8 8.5Z" fill="var(--attachment-type-stickers-color)"></path>-->
                                                                     <!--            </svg>-->
                                                                     <!--         </div>-->
                                                                     <!--         <span class="erpdyial tviruh8d gfz4du6o r7fjleex lhj4utae le5p0ye3">New Sticker</span><input accept="image/*" type="file" style="display: none;">-->
                                                                     <!--      </div>-->
                                                                     <!--   </li>-->
                                                                     <!--</div>-->
                                                                     <!--<div class="kanlod6e no3z30ja g1eqewly inww9tbj"></div>-->
                                                                     <!--<div class="bugiwsl0 fooq7fky">-->
                                                                     <!--   <li tabindex="0" class="jScby Iaqxu FCS6Q _2UNQo" data-animate-dropdown-item="true" style="opacity: 1;">-->
                                                                     <!--      <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n ajgl1lbb lniyxyh2 fooq7fky bcfko8ch">-->
                                                                     <!--         <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l tw2komxm nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 ac2vgrno sap93d0t r15c9g6i oz083wsx">-->
                                                                     <!--            <svg width="20" height="16" viewBox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                                                                     <!--               <path fill-rule="evenodd" clip-rule="evenodd" d="M3.00007 2H17.0001C17.5501 2 18.0001 1.55 18.0001 1C18.0001 0.45 17.5501 0 17.0001 0H3.00007C2.45007 0 2.00007 0.45 2.00007 1C2.00007 1.55 2.45007 2 3.00007 2ZM18.1601 3.8C18.0701 3.34 17.6601 3 17.1801 3H2.82007C2.34007 3 1.93007 3.34 1.84007 3.8L0.840074 8.8C0.720074 9.42 1.19007 10 1.82007 10H2.00007V15C2.00007 15.55 2.45007 16 3.00007 16H11.0001C11.5501 16 12.0001 15.55 12.0001 15V10H16.0001V15C16.0001 15.55 16.4501 16 17.0001 16C17.5501 16 18.0001 15.55 18.0001 15V10H18.1801C18.8101 10 19.2801 9.42 19.1601 8.8L18.1601 3.8ZM4.00007 14H10.0001V10H4.00007V14Z" fill="var(--attachment-type-catalog-color)"></path>-->
                                                                     <!--            </svg>-->
                                                                     <!--         </div>-->
                                                                     <!--         <span class="erpdyial tviruh8d gfz4du6o r7fjleex lhj4utae le5p0ye3">Catalog</span>-->
                                                                     <!--      </div>-->
                                                                     <!--   </li>-->
                                                                     <!--</div>-->
                                                                     <!--<div class="bugiwsl0 fooq7fky">-->
                                                                     <!--   <li tabindex="0" class="jScby Iaqxu FCS6Q _2UNQo" data-animate-dropdown-item="true" style="opacity: 1;">-->
                                                                     <!--      <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n ajgl1lbb lniyxyh2 fooq7fky bcfko8ch">-->
                                                                     <!--         <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l tw2komxm nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 ac2vgrno sap93d0t r15c9g6i oz083wsx">-->
                                                                     <!--            <span data-icon="lightning" class="">-->
                                                                     <!--               <svg viewBox="0 0 13 22" height="20" width="20" preserveAspectRatio="xMidYMid meet" class="d5uc4jgk">-->
                                                                     <!--                  <title>lightning</title>-->
                                                                     <!--                  <path d="M4.48313 22C4.05536 22 3.72536 21.6211 3.78647 21.1933L4.88647 13.4444H0.608689C-0.466867 13.4444 0.205356 12.5278 0.2298 12.4911C1.7698 9.76556 4.0798 5.73222 7.13536 0.354444C7.25758 0.134444 7.50202 0 7.74647 0C8.17424 0 8.50424 0.378889 8.44313 0.806667L7.34313 8.55556H11.6331C12.122 8.55556 12.3909 8.78778 12.122 9.36222C8.10091 16.3778 5.76647 20.4722 5.09424 21.6456C4.97202 21.8656 4.7398 22 4.48313 22Z" fill="currentColor"></path>-->
                                                                     <!--               </svg>-->
                                                                     <!--            </span>-->
                                                                     <!--         </div>-->
                                                                     <!--         <span class="erpdyial tviruh8d gfz4du6o r7fjleex lhj4utae le5p0ye3">Quick Replies</span>-->
                                                                     <!--      </div>-->
                                                                     <!--   </li>-->
                                                                     <!--</div>-->
                                                                     <!--<div class="bugiwsl0 fooq7fky">-->
                                                                     <!--   <li tabindex="0" class="jScby Iaqxu FCS6Q _2UNQo" data-animate-dropdown-item="true" style="opacity: 1;">-->
                                                                     <!--      <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n ajgl1lbb lniyxyh2 fooq7fky bcfko8ch">-->
                                                                     <!--         <div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l tw2komxm nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 ac2vgrno sap93d0t r15c9g6i oz083wsx">-->
                                                                     <!--            <svg opacity="1" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">-->
                                                                     <!--               <path d="M20 3.29721C19.8845 3.29721 19.7689 3.34169 19.6889 3.43055L18.9867 4.13282C18.8089 4.31055 18.5333 4.31055 18.3555 4.13282L17.6533 3.43055C17.4755 3.25282 17.2 3.25282 17.0222 3.43055L16.32 4.13282C16.1422 4.31055 15.8667 4.31055 15.6889 4.13282L14.9867 3.43055C14.8089 3.25282 14.5333 3.25282 14.3555 3.43055L13.6533 4.13282C13.4755 4.31055 13.2 4.31055 13.0222 4.13282L12.32 3.43055C12.1422 3.25282 11.8667 3.25282 11.6889 3.43055L10.9867 4.13282C10.8089 4.31055 10.5333 4.31055 10.3555 4.13282L9.64447 3.42168C9.46667 3.24388 9.19114 3.24388 9.01333 3.42168L8.31114 4.13282C8.13333 4.31055 7.85781 4.31055 7.68 4.13282L6.97781 3.42168C6.8 3.24388 6.52447 3.24388 6.34667 3.42168L5.64447 4.13282C5.46667 4.31055 5.19114 4.31055 5.01333 4.13282L4.31114 3.42168C4.23114 3.34168 4.11553 3.29721 4 3.29721V20.7106C4.11553 20.7106 4.23114 20.6662 4.31114 20.5772L5.01333 19.875C5.19114 19.6972 5.46667 19.6972 5.64447 19.875L6.34667 20.5772C6.52447 20.755 6.8 20.755 6.97781 20.5772L7.68 19.875C7.85781 19.6972 8.13333 19.6972 8.31114 19.875L9.01333 20.5772C9.19114 20.755 9.46667 20.755 9.64447 20.5772L10.3467 19.875C10.5245 19.6972 10.8 19.6972 10.9778 19.875L11.68 20.5772C11.8578 20.755 12.1333 20.755 12.3111 20.5772L13.0133 19.875C13.1911 19.6972 13.4667 19.6972 13.6445 19.875L14.3467 20.5772C14.5245 20.755 14.8 20.755 14.9778 20.5772L15.68 19.875C15.8578 19.6972 16.1333 19.6972 16.3111 19.875L17.0133 20.5772C17.1911 20.755 17.4667 20.755 17.6445 20.5772L18.3467 19.875C18.5245 19.6972 18.8 19.6972 18.9778 19.875L19.68 20.5772C19.7689 20.6662 19.8845 20.7106 19.9911 20.7106V3.29721H20ZM16.4445 16.4439H7.55553C7.06667 16.4439 6.66667 16.0439 6.66667 15.555C6.66667 15.0662 7.06667 14.6662 7.55553 14.6662H16.4445C16.9333 14.6662 17.3333 15.0662 17.3333 15.555C17.3333 16.0439 16.9333 16.4439 16.4445 16.4439ZM16.4445 12.8884H7.55553C7.06667 12.8884 6.66667 12.4884 6.66667 11.9995C6.66667 11.5106 7.06667 11.1106 7.55553 11.1106H16.4445C16.9333 11.1106 17.3333 11.5106 17.3333 11.9995C17.3333 12.4884 16.9333 12.8884 16.4445 12.8884ZM16.4445 9.33283H7.55553C7.06667 9.33283 6.66667 8.93283 6.66667 8.44388C6.66667 7.95502 7.06667 7.55502 7.55553 7.55502H16.4445C16.9333 7.55502 17.3333 7.95502 17.3333 8.44388C17.3333 8.93283 16.9333 9.33283 16.4445 9.33283Z" fill="var(--attachment-type-orders-color)"></path>-->
                                                                     <!--            </svg>-->
                                                                     <!--         </div>-->
                                                                     <!--         <span class="erpdyial tviruh8d gfz4du6o r7fjleex lhj4utae le5p0ye3">Order</span>-->
                                                                     <!--      </div>-->
                                                                     <!--   </li>-->
                                                                     <!--</div>-->
                                                                  </div>
                                                               </ul>
                                                            </div>
                                                       </span>
                                                    </div>
                                                 </div>
                                              </div>
                                              <div class="_1VZX7">
                                                 <div tabindex="-1" class="_3Uu1_">
                                                    <div class="g0rxnol2 ln8gz9je lexical-rich-text-input" id="main_text_box">
                                                       <div class="to2l77zo gfz4du6o ag5g9lrv bze30y65 kao4egtt" oninput="javascript:show_buttons();" style="max-height: 7.35em; min-height: 1.47em; user-select: text; white-space: pre-wrap; word-break: break-word;" id="inner_text_box" contenteditable="true" role="textbox" spellcheck="true" title="Type a message" tabindex="10" data-tab="10" data-lexical-editor="true"></div>
                                                       <div class="lhggkp7q qq0sjtgm jxacihee c3x5l3r8 b9fczbqn t35qvd06 m62443ks rkxvyd19 c5h0bzs2 bze30y65 kao4egtt" id="textbox_title">Type a message</div>
                                                    </div>
                                                 </div>
                                                 <div class="_2xy_p _3XKXx">
                                                    <button class="svlsagor qssinsw9 lniyxyh2 p357zi0d ac2vgrno gndfcl4n" id="voice_mess_btn" aria-label="Voice message" data-tab="11">
                                                       <span data-icon="ptt" class="">
                                                          <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                             <title>ptt</title>
                                                             <path fill="currentColor" d="M11.999,14.942c2.001,0,3.531-1.53,3.531-3.531V4.35c0-2.001-1.53-3.531-3.531-3.531 S8.469,2.35,8.469,4.35v7.061C8.469,13.412,9.999,14.942,11.999,14.942z M18.237,11.412c0,3.531-2.942,6.002-6.237,6.002 s-6.237-2.471-6.237-6.002H3.761c0,4.001,3.178,7.297,7.061,7.885v3.884h2.354v-3.884c3.884-0.588,7.061-3.884,7.061-7.885 L18.237,11.412z"></path>
                                                          </svg>
                                                       </span>
                                                    </button>
                                                    <button data-tab="11" aria-label="Send" id="send_mess_btn" onclick="javascript:send_message();" class="tvf2evcx oq44ahr5 lb5m6g5c svlsagor p2rjqpw5 epia9gcq hide">
                                                        <span data-icon="send" class="">
                                                            <svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24">
                                                                <title>send</title>
                                                                <path fill="currentColor" d="M1.101,21.757L23.8,12.028L1.101,2.3l0.011,7.912l13.623,1.816L1.112,13.845 L1.101,21.757z"></path>
                                                            </svg>
                                                        </span>
                                                    </button>
                                                 </div>
                                              </div>
                                           </div>
                                        </span>
                                     </div>
                                  </div>
                                  <div class="lhggkp7q qq0sjtgm tkdu00h0 ln8gz9je">
                                     <div class="lhggkp7q jxacihee tkdu00h0 cm280p3y ln8gz9je">
                                        <div class="g0rxnol2"></div>
                                        <div class="g0rxnol2"></div>
                                        <div class="g0rxnol2"></div>
                                        <div class="g0rxnol2"></div>
                                        <div class="g0rxnol2"></div>
                                        <div class="g0rxnol2"></div>
                                     </div>
                                  </div>
                                  <input accept="image/*" type="file" style="display: none;">
                                  <div class="lhggkp7q qq0sjtgm tkdu00h0 ln8gz9je"></div>
                                  <div class="lhggkp7q qq0sjtgm tkdu00h0 ln8gz9je"></div>
                                  <div class="lhggkp7q ln8gz9je"></div>
                                  <div class="lhggkp7q qq0sjtgm tkdu00h0 ln8gz9je"></div>
                                  <div class="lhggkp7q qq0sjtgm tkdu00h0 ln8gz9je"></div>
                               </footer>
                               <span class=""></span>
                            </div>
                        </div>  
                        <div class="_2Ts6i _1xFRo">
                            <span class="lhggkp7q qq0sjtgm ebjesfe0 jxacihee tkdu00h0">
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- custom whatsapp web code end -->
        </div>
    </div>
<?php init_tail(); ?>


<script type="text/javascript">
    var _img_path   = "<?php echo APP_CHAT_IMGS_PATH; ?>";
    var _video_path = "<?php echo APP_CHAT_VIDEOS_PATH; ?>";
    var _audio_path = "<?php echo APP_CHAT_AUDIOS_PATH; ?>";
    var _docs_path  = "<?php echo APP_CHAT_DOCS_PATH; ?>";    
    var _stic_path  = "<?php echo APP_CHAT_STICKERS_PATH; ?>";
    var _wa_number  = "<?php echo $wa_number; ?>";
    var _wa_name    = "<?php echo $wa_name; ?>";
    var _p_num      = '';
</script>
<script type="text/javascript" src="<?php echo APP_CHAT_TEMPLATE_PATH; ?>js/darshan.js"></script>
</body>

</html>