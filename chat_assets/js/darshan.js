$(function () {
	add_hotkey("Esc", function () {
      	$('._199zF').removeClass('_2IMPQ');
	    if(!$("#main").hasClass("hide"))$("#main").addClass('hide');
	    $("#blank_page").removeClass('hide');
	});
	
	//need to load all contacts
	load_all_chat_contacts('');
	
	if(_wa_number != "" && _wa_name != "")
	{
	    load_contact_chats(_wa_number,_wa_name);
	}
	
	$("#search_text_box").focusin(function () {
        if($("#search_mblock").hasClass("_1tRmd") && $("#search_block").hasClass("_1biMM"))
        {
            if($("#search_text_box").text().trim().length == 0){
                $("#search_mblock").removeClass('_1tRmd');
                $("#search_block").removeClass('_1biMM');
            }
        }
        else
        {
            $("#search_mblock").addClass('_1tRmd');
            $("#search_block").addClass('_1biMM');
        }
    });
    $("#search_text_box").focusout(function () {
        if($("#search_mblock").hasClass("_1tRmd") && $("#search_block").hasClass("_1biMM"))
        {
            if($("#search_text_box").text().trim().length == 0){
                $("#search_mblock").removeClass('_1tRmd');
                $("#search_block").removeClass('_1biMM');
            }
        }
        else
        {
            $("#search_mblock").addClass('_1tRmd');
            $("#search_block").addClass('_1biMM');
        }
        
        if($("#search_text_box").text().trim().length == 0)
        {
            load_all_chat_contacts();   
        }
    });
});

// $("#search_text_box").focus(function() {
//     var _len = $("#search_text_box").text().trim().length;
// 	var _s_len = $("#search_text_box").text().length;
    
//     if($("#search_mblock").hasClass("_1tRmd") && $("#search_block").hasClass("_1biMM"))
//     {
//         $("#search_mblock").removeClass('_1tRmd');
//         $("#search_block").removeClass('_1biMM');
//     }
//     else
//     {
//         $("#search_mblock").addClass('_1tRmd');
//         $("#search_block").addClass('_1biMM');
//     }
// });

function load_all_chat_contacts(val)
{
	var data = {};
	data.search = val;
	$.post(admin_url + 'whatsapp/load_all_chat_contacts/', data).done(function(response) {
	      response = JSON.parse(response);
	      if (response.success) {
      	  	var _row_count = 0;
      	  	$("#chat_contact_list").html("");
          	$.each(response.data, function (i, obj) {
          		var _time = '';
				_time = formatDate(obj.timestamp);
				
				if(_time == "TODAY")
				{
				    _time = new Date(obj.timestamp).toLocaleTimeString().replace(/([\d]+:[\d]{2})(:[\d]{2})(.*)/, "$1$3")
				}
				
				var _last_mess = '';
				
				if(obj.wa_type == "I")
				{
				    if(obj.mess_type == 'text'){
				        var _un_read_mess = '';
				        if(obj.is_read == 0)
				        {
				            _un_read_mess = '<span class="" id="read_cls'+obj.wa_number+'"><div class="_2H6nH" style="transform: scaleX(1) scaleY(1); opacity: 1;"><span class="l7jjieqr cfzgl7ar ei5e7seu h0viaqh7 tpmajp1w c0uhu3dl riy2oczp dsh4tgtl sy6s5v3r gz7w46tb lyutrhe2 qfejxiq4 fewfhwl7 ovhn1urg ap18qm3b ikwl5qvt j90th5db aumms1qt" aria-label="1 unread message">1</span></div></span>';
				        }
				        _last_mess = '<div class="_2KKXC"><div class="vQ0w7"><span class="p357zi0d r15c9g6i" title="'+obj.text_message+'"><span dir="ltr" aria-label="" style="min-height: 0px;" class="ggj6brxn gfz4du6o r7fjleex g0rxnol2 lhj4utae le5p0ye3 l7jjieqr _11JPr">'+obj.text_message+'</span></span></div><div role="gridcell" aria-colindex="1" class="Dvjym">'+_un_read_mess+'<span class=""></span><span class=""></span></div></div>';
				    }
				    else
				    {
				        var _un_read_mess = ''; var _type = obj.mess_type;
				        if(obj.is_read == 0)
				        {
				            _un_read_mess = '<span class="" id="read_cls'+obj.wa_number+'"><div class="_2H6nH" style="transform: scaleX(1) scaleY(1); opacity: 1;"><span class="l7jjieqr cfzgl7ar ei5e7seu h0viaqh7 tpmajp1w c0uhu3dl riy2oczp dsh4tgtl sy6s5v3r gz7w46tb lyutrhe2 qfejxiq4 fewfhwl7 ovhn1urg ap18qm3b ikwl5qvt j90th5db aumms1qt" aria-label="1 unread message">1</span></div></span>';
				        }
				        _last_mess = '<div class="_2KKXC"><div class="vQ0w7"><span class="p357zi0d r15c9g6i" title="'+_type.replace(/\w\S*/g, function (txt) { return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase(); })+'"><span dir="ltr" aria-label="" style="min-height: 0px;" class="ggj6brxn gfz4du6o r7fjleex g0rxnol2 lhj4utae le5p0ye3 l7jjieqr _11JPr">'+_type.replace(/\w\S*/g, function (txt) { return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase(); })+'</span></span></div><div role="gridcell" aria-colindex="1" class="Dvjym">'+_un_read_mess+'<span class=""></span><span class=""></span></div></div>';
				    }
				}
				else
				{
				    let _svg_icon = '';
					// message status.
					if(obj.is_read >= 1)
					{
						_svg_icon = '<div class="NjO7z _1ckyZ"><span data-icon="status-dblcheck" class=""><svg viewBox="0 0 18 18" height="18" width="18" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 18 18"><title>status-dblcheck</title><path fill="currentColor" d="M17.394,5.035l-0.57-0.444c-0.188-0.147-0.462-0.113-0.609,0.076l-6.39,8.198 c-0.147,0.188-0.406,0.206-0.577,0.039l-0.427-0.388c-0.171-0.167-0.431-0.15-0.578,0.038L7.792,13.13 c-0.147,0.188-0.128,0.478,0.043,0.645l1.575,1.51c0.171,0.167,0.43,0.149,0.577-0.039l7.483-9.602 C17.616,5.456,17.582,5.182,17.394,5.035z M12.502,5.035l-0.57-0.444c-0.188-0.147-0.462-0.113-0.609,0.076l-6.39,8.198 c-0.147,0.188-0.406,0.206-0.577,0.039l-2.614-2.556c-0.171-0.167-0.447-0.164-0.614,0.007l-0.505,0.516 c-0.167,0.171-0.164,0.447,0.007,0.614l3.887,3.8c0.171,0.167,0.43,0.149,0.577-0.039l7.483-9.602 C12.724,5.456,12.69,5.182,12.502,5.035z"></path></svg></span></div>';
					}
					else if(obj.is_delivered >= 1)
					{
						_svg_icon = '<div class="NjO7z"><span data-icon="status-dblcheck" class=""><svg viewBox="0 0 18 18" height="18" width="18" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 18 18"><title>status-dblcheck</title><path fill="currentColor" d="M17.394,5.035l-0.57-0.444c-0.188-0.147-0.462-0.113-0.609,0.076l-6.39,8.198 c-0.147,0.188-0.406,0.206-0.577,0.039l-0.427-0.388c-0.171-0.167-0.431-0.15-0.578,0.038L7.792,13.13 c-0.147,0.188-0.128,0.478,0.043,0.645l1.575,1.51c0.171,0.167,0.43,0.149,0.577-0.039l7.483-9.602 C17.616,5.456,17.582,5.182,17.394,5.035z M12.502,5.035l-0.57-0.444c-0.188-0.147-0.462-0.113-0.609,0.076l-6.39,8.198 c-0.147,0.188-0.406,0.206-0.577,0.039l-2.614-2.556c-0.171-0.167-0.447-0.164-0.614,0.007l-0.505,0.516 c-0.167,0.171-0.164,0.447,0.007,0.614l3.887,3.8c0.171,0.167,0.43,0.149,0.577-0.039l7.483-9.602 C12.724,5.456,12.69,5.182,12.502,5.035z"></path></svg></span></div>';
					}
					else
					{
						_svg_icon = '<div class="NjO7z"><span data-icon="status-check" class=""><svg viewBox="0 0 14 18" height="18" width="14" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 14 18"><title>status-check</title><path fill="currentColor" d="M12.502,5.035l-0.57-0.444c-0.188-0.147-0.462-0.113-0.609,0.076l-6.39,8.198 c-0.147,0.188-0.406,0.206-0.577,0.039l-2.614-2.556c-0.171-0.167-0.447-0.164-0.614,0.007l-0.505,0.516 c-0.167,0.171-0.164,0.447,0.007,0.614l3.887,3.8c0.171,0.167,0.43,0.149,0.577-0.039l7.483-9.602 C12.724,5.456,12.69,5.182,12.502,5.035z"></path></svg></span></div>';
					}
					
					if(obj.mess_type == 'text'){
					    _last_mess = '<div class="_2KKXC"><div class="vQ0w7"><span class="p357zi0d r15c9g6i" title="'+obj.text_message+'"><div class="NjO7z _1ckyZ">'+_svg_icon+'</div><span dir="ltr" aria-label="" style="min-height: 0px;" class="ggj6brxn gfz4du6o r7fjleex g0rxnol2 lhj4utae le5p0ye3 l7jjieqr _11JPr">'+obj.text_message+'</span></span></div><div role="gridcell" aria-colindex="1" class="Dvjym"><span class=""></span><span class=""></span><span class=""></span></div></div>';
					}
					else
					{
					    var _type = obj.mess_type;
					    _last_mess = '<div class="_2KKXC"><div class="vQ0w7"><span class="p357zi0d r15c9g6i" title="'+_type.replace(/\w\S*/g, function (txt) { return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase(); })+'">'+_svg_icon+'<span dir="ltr" aria-label="" style="min-height: 0px;" class="ggj6brxn gfz4du6o r7fjleex g0rxnol2 lhj4utae le5p0ye3 l7jjieqr _11JPr">'+_type.replace(/\w\S*/g, function (txt) { return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase(); })+'</span></span></div><div role="gridcell" aria-colindex="1" class="Dvjym"><span class=""></span><span class=""></span><span class=""></span></div></div>';
					}
				}
				
            	//got the updated data need to update the summery
 				$("#chat_contact_list").append('<div class="lhggkp7q ln8gz9je rx9719la" style="transition: none 0s ease 0s; height: 72px; transform: translateY('+_row_count+'px);" role="listitem" onclick="javascript:load_contact_chats('+obj.wa_number+',\''+obj.profile_name+'\');"><div class="g0rxnol2"><div id="active_main_cls" tabindex="-1" class="active_main_cls" aria-selected="false" role="row"><div id="'+obj.wa_number+'" class="_199zF _3j691"><div class="_1AHcd"><div class="_13jwn"><div><div class="g0rxnol2 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb" style="height: 49px; width: 49px;"><div class="lhggkp7q qq0sjtgm tkdu00h0 p357zi0d gndfcl4n ac2vgrno ln8gz9je ppled2lx bmttxqfw ban5wmpu"><span data-icon="default-user" class=""><svg viewBox="0 0 212 212" height="212" width="212" preserveAspectRatio="xMidYMid meet" class="ln8gz9je ppled2lx" version="1.1" x="0px" y="0px" enable-background="new 0 0 212 212"><title>'+obj.profile_name+'</title><path fill="#DFE5E7" class="background" d="M106.251,0.5C164.653,0.5,212,47.846,212,106.25S164.653,212,106.25,212C47.846,212,0.5,164.654,0.5,106.25 S47.846,0.5,106.251,0.5z"></path><g><path fill="#FFFFFF" class="primary" d="M173.561,171.615c-0.601-0.915-1.287-1.907-2.065-2.955c-0.777-1.049-1.645-2.155-2.608-3.299 c-0.964-1.144-2.024-2.326-3.184-3.527c-1.741-1.802-3.71-3.646-5.924-5.47c-2.952-2.431-6.339-4.824-10.204-7.026 c-1.877-1.07-3.873-2.092-5.98-3.055c-0.062-0.028-0.118-0.059-0.18-0.087c-9.792-4.44-22.106-7.529-37.416-7.529 s-27.624,3.089-37.416,7.529c-0.338,0.153-0.653,0.318-0.985,0.474c-1.431,0.674-2.806,1.376-4.128,2.101 c-0.716,0.393-1.417,0.792-2.101,1.197c-3.421,2.027-6.475,4.191-9.15,6.395c-2.213,1.823-4.182,3.668-5.924,5.47 c-1.161,1.201-2.22,2.384-3.184,3.527c-0.964,1.144-1.832,2.25-2.609,3.299c-0.778,1.049-1.464,2.04-2.065,2.955 c-0.557,0.848-1.033,1.622-1.447,2.324c-0.033,0.056-0.073,0.119-0.104,0.174c-0.435,0.744-0.79,1.392-1.07,1.926 c-0.559,1.068-0.818,1.678-0.818,1.678v0.398c18.285,17.927,43.322,28.985,70.945,28.985c27.678,0,52.761-11.103,71.055-29.095 v-0.289c0,0-0.619-1.45-1.992-3.778C174.594,173.238,174.117,172.463,173.561,171.615z"></path><path fill="#FFFFFF" class="primary" d="M106.002,125.5c2.645,0,5.212-0.253,7.68-0.737c1.234-0.242,2.443-0.542,3.624-0.896 c1.772-0.532,3.482-1.188,5.12-1.958c2.184-1.027,4.242-2.258,6.15-3.67c2.863-2.119,5.39-4.646,7.509-7.509 c0.706-0.954,1.367-1.945,1.98-2.971c0.919-1.539,1.729-3.155,2.422-4.84c0.462-1.123,0.872-2.277,1.226-3.458 c0.177-0.591,0.341-1.188,0.49-1.792c0.299-1.208,0.542-2.443,0.725-3.701c0.275-1.887,0.417-3.827,0.417-5.811 c0-1.984-0.142-3.925-0.417-5.811c-0.184-1.258-0.426-2.493-0.725-3.701c-0.15-0.604-0.313-1.202-0.49-1.793 c-0.354-1.181-0.764-2.335-1.226-3.458c-0.693-1.685-1.504-3.301-2.422-4.84c-0.613-1.026-1.274-2.017-1.98-2.971 c-2.119-2.863-4.646-5.39-7.509-7.509c-1.909-1.412-3.966-2.643-6.15-3.67c-1.638-0.77-3.348-1.426-5.12-1.958 c-1.181-0.355-2.39-0.655-3.624-0.896c-2.468-0.484-5.035-0.737-7.68-0.737c-21.162,0-37.345,16.183-37.345,37.345 C68.657,109.317,84.84,125.5,106.002,125.5z"></path></g></svg></span></div></div></div></div></div><div class="_8nE1Y"><div role="gridcell" aria-colindex="2" class="y_sn4"><div class="_21S-L"><div class="Mk0Bp _30scZ"><span dir="auto" title="'+obj.profile_name+'" aria-label="" style="min-height: 0px;" class="ggj6brxn gfz4du6o r7fjleex g0rxnol2 lhj4utae le5p0ye3 l7jjieqr _11JPr">'+obj.profile_name+'</span></div></div><div class="Dvjym"><span class="aprpv14t">'+_time+'</span></div></div>'+_last_mess+'</div></div></div></div></div>');
            	_row_count = _row_count + 72;
    		});
    		$("#chat_contact_list").css({'height': _row_count+'px'});
	      }
	  });
}

function load_contact_chats(wa_number,name,is_check = 0)
{
	var data = {};
	var _html_data = '';
	var _old_d = ''; var _new_d = '';var _dt = ''; var _is_hit = 1; var _pro_name = ''; 
	data.wa_number = wa_number;
	
	if(is_check == 1)
	{
	    if(wa_number != _p_num)
	    {
	        _is_hit = 0;
	    }
	}
	
	if(_is_hit){
	    $.post(admin_url + 'whatsapp/load_contact_chats/', data).done(function(response) {
	      response = JSON.parse(response);
	      if (response.success) {
	        $("#read_cls"+wa_number).addClass('hide');
	      	$("#real-time-chat").html('');
      		$('._199zF').removeClass('_2IMPQ');
	      	$("#"+wa_number).addClass('_2IMPQ');
	      	// $("#head-img-title").text(name);
	      	// $("#head-title").text(name);
	      	// $("#txt_profile_name").val(name);
	      	$("#txt_phone_numer").val(wa_number);

	      	_html_data += '<div class="FdUCm"></div><div tabindex="-1" class="n5hs2j7m oq31bsqd gx1rr48f qh5tioqs" data-tab="8" role="application">';
          	$.each(response.data, function (i, obj) {
          		// need load the data for the cahts
          		_old_d = formatDate(obj.timestamp);
          		if(_old_d != _new_d && obj.mess_type != "reaction")
          		{
          			_html_data += '<div class="_1jHIY _2OvAm _2zFLj focusable-list-item" tabindex="-1"><div class="UzMP7 n6BPp"><span dir="auto" aria-label="" style="min-height: 0px;" class="_11JPr">'+_old_d+'</span></div></div>';
          		}
                
          		//need to find the media type and set the response as per type.
          		if(obj.wa_type == "I")
          		{
          		    _pro_name = obj.profile_name;
          			_dt = new Date(obj.timestamp);
					let newTime = _dt.toLocaleTimeString('en-US');
					let hour = newTime.split(":")[0];
					let amPm = newTime.split(" ")[1];
					let seconds = newTime.split(":")[2].replace(amPm,'');

					let noSeconds = newTime.replace(":"+seconds,' ');

					if(parseInt(hour)<9){
					    noSeconds= "0"+noSeconds;
					}
                    
          			if(obj.mess_type == "text")
          			{
          				_html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj" data-id="'+obj.wamid+'"><div class="message-in focusable-list-item _1AOLJ _2UtSC _1jHIY"><span class=""></span><div class="UzMP7 _1uv-a _3m5cz"><span data-icon="tail-in" class="p0s8B"><svg viewBox="0 0 8 13" height="13" width="8" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 8 13"><title>tail-in</title><path opacity="0.13" fill="#0000000" d="M1.533,3.568L8,12.193V1H2.812 C1.042,1,0.474,2.156,1.533,3.568z"></path><path fill="currentColor" d="M1.533,2.568L8,11.193V0L2.812,0C1.042,0,0.474,1.156,1.533,2.568z"></path></svg></span><div class="_1BOF7 _2AOIt"><span aria-label="'+obj.profile_name+':"></span><div><div class="cm280p3y to2l77zo n1yiu2zv c6f98ldp ooty25bp oq31bsqd"><div class="copyable-text" data-pre-plain-text="'+obj.profile_name+': "><div class="_21Ahp"><span dir="ltr" aria-label="" style="min-height: 0px;" class="_11JPr selectable-text copyable-text"><span>'+obj.text_message+'</span></span><span class=""><span class="o38k74y6 i86elurf neme6l2y kojwoqec bbl9m3t3 i5tg98hk jfqm35v0 przvwfww bdbt56hn cr2cog7z" aria-hidden="true"><span class="tvf2evcx oq44ahr5">'+noSeconds+'</span></span></span></div></div><div class="g0rxnol2 g2bpp9au faxx4fbg aja0i6dq jnwc1y2a bn7x0pqn qnz2jpws"><div class="gq1t1y46 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span></div></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div></div></div><div class="p357zi0d g0rxnol2 blj1rie1 px10qoeu ltyqj8pj okbql4zm ex3gcxaf"></div></div></div></div>';
          			}
          			else if(obj.mess_type == "image")
          			{
						var t_w = 340; var t_h = 330;

						// custom div logic
						var v_fact = t_h/obj.img_width; 
						var h_fact = t_w/obj.img_height;
						var im_fact = Math.min(v_fact, h_fact);
						var new_height = obj.img_height * im_fact;
						var new_width = obj.img_width * im_fact;

						_html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj" data-id="'+obj.wamid+'"><div class="_3EyT- message-in focusable-list-item _1AOLJ _2UtSC _1jHIY"><span class=""></span><div class="UzMP7 _27hEJ _3m5cz"><span data-icon="tail-in" class="p0s8B"><svg viewBox="0 0 8 13" height="13" width="8" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 8 13"><title>tail-in</title><path opacity="0.13" fill="#0000000" d="M1.533,3.568L8,12.193V1H2.812 C1.042,1,0.474,2.156,1.533,3.568z"></path><path fill="currentColor" d="M1.533,2.568L8,11.193V0L2.812,0C1.042,0,0.474,1.156,1.533,2.568z"></path></svg></span><div class="_1BOF7 _2AOIt"><span aria-label="'+obj.profile_name+':"></span><div class="cm280p3y ktbp76dp ocd2b0bc folpon7g aa0kojfi snweb893 g0rxnol2 jnl3jror"><div><div role="button" tabindex="0" aria-label="Open Picture" class="gndfcl4n l8fojup5 paxyh2gw sfeitywo cqsf3vkf p357zi0d ac2vgrno laorhtua gfz4du6o r7fjleex g0rxnol2" style="width: '+new_width+'px; height: '+new_height+'px;"><span class=""></span><div class="g0rxnol2 ln8gz9je ppled2lx"><div class="lhggkp7q jnl3jror p357zi0d gndfcl4n ac2vgrno ln8gz9je ppled2lx"><img src="'+_img_path+obj.media_url+'" class="jciay5ix tvf2evcx oq44ahr5 lb5m6g5c fsmudgz7" style="width: 100%;"></div><div class="lhggkp7q jnl3jror p357zi0d gndfcl4n ac2vgrno ln8gz9je ppled2lx"><img src="'+_img_path+obj.media_url+'" class="jciay5ix tvf2evcx oq44ahr5 lb5m6g5c osz0hll6 nq7eualt em5jvqoa a21kwdn3" style="width: 100%;" onclick="javascript:open_image_file(\''+obj.media_url+'\',\''+obj.profile_name+'\','+obj.img_width+','+obj.img_height+',\'I\');"></div></div><div class="lhggkp7q jxacihee tkdu00h0 b9fczbqn ln8gz9je he7yjufn e1lnay39"></div></div><div class="dpkuihx7 lhggkp7q j2mzdvlq b9fczbqn"><div class="pp8r7oc8 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span></div></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div role="button" tabindex="0" aria-label="Forward media" class="_1Gsa4 p357zi0d gndfcl4n ac2vgrno cxkis295 rqm6ogl5 i5tg98hk f9ovudaz przvwfww gx1rr48f f8jlpxt4 hnx8ox4h k17s6i4e ofejerhi ilbp7ui4 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb a27i2aag rtx6r8la e3b81npk oa9ii99z fb82vjfj"><span data-icon="forward-chat" class="r83rrh3w"><svg viewBox="0 0 25 25" height="25" width="25" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 25 25"><title>forward-chat</title><path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor" d="M14.248,6.973c0-0.614,0.741-0.921,1.174-0.488l5.131,5.136 c0.269,0.269,0.269,0.704,0,0.973l-5.131,5.136c-0.433,0.433-1.174,0.126-1.174-0.488v-2.319c-4.326,0-7.495,1.235-9.85,3.914 c-0.209,0.237-0.596,0.036-0.511-0.268c1.215-4.391,4.181-8.492,10.361-9.376V6.973z"></path></svg></span></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div></div></div><div class="p357zi0d g0rxnol2 cvsrm5e1 px10qoeu ltyqj8pj okbql4zm ex3gcxaf"></div></div></div></div>';
          			}
                    else if(obj.mess_type == "document")
                    {
                        var _file_type = obj.media_mime_type.split('/');
                        _html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj _3sxvM" data-id="'+obj.wamid+'"><div class="_3EyT- message-in focusable-list-item _1AOLJ _2UtSC _1jHIY"><span class=""></span><div class="UzMP7 _3XzVs _3m5cz"><span data-icon="tail-in" class="p0s8B"><svg viewBox="0 0 8 13" height="13" width="8" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 8 13"><title>tail-in</title><path opacity="0.13" fill="#0000000" d="M1.533,3.568L8,12.193V1H2.812 C1.042,1,0.474,2.156,1.533,3.568z"></path><path fill="currentColor" d="M1.533,2.568L8,11.193V0L2.812,0C1.042,0,0.474,1.156,1.533,2.568z"></path></svg></span><div class="_1BOF7 _2AOIt"><span aria-label="'+obj.profile_name+':"></span><div class="cm280p3y m3h9lho3 lna84pfr psacz3a6 rku33uoa mmw11n2j"><div role="button" tabindex="0" title="Download &quot;'+obj.media_url+'&quot;" class="cm280p3y p357zi0d f8m0rgwh elxb2u3l ln8gz9je gfz4du6o r7fjleex gtscxtjd tffp5ko5 l8fojup5 paxyh2gw"><div class="l8fojup5 paxyh2gw sfeitywo cqsf3vkf rcg4vxlo gfz4du6o r7fjleex aja0x350 ln8gz9je rrq4r3yd"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t r15c9g6i lqdozo90 igb3k0ri bavixdlz nntdgyy8"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7" style="flex-shrink: 0;"><div class="sxl192xd hbhfgwk1 fs6hn1up ekdr8vow icon-doc-generic"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 g0rxnol2 g3ewzqzm tt8xd2xn mpdn4nr2 spjzgwxb a3oefunm" style="flex-grow: 1;"><div class="gfz4du6o r7fjleex lhj4utae m1c2hokz c32ccnay suguakab aoi073rw"><span dir="auto" aria-label="" style="min-height: 0px;" class="_11JPr">'+obj.media_url+'</span></div><div class="e4p1bexh lak21jic ocd2b0bc f9ovudaz aa0kojfi gx1rr48f cr2cog7z sabn9a5k ekmn1tbb hys5s3z0 ktnphmnq hpb4froj tf9oak2v"><span data-meta-key="type" class="l7jjieqr gfz4du6o r7fjleex lhj4utae le5p0ye3 p8zrgzvm" title="'+_file_type[1].toUpperCase()+'">'+_file_type[1].toUpperCase()+'</span><span class="l7jjieqr gfz4du6o r7fjleex lhj4utae le5p0ye3 p8zrgzvm tt8xd2xn mw4yctpw mpdn4nr2 qnz2jpws"></span><span class="l7jjieqr gfz4du6o r7fjleex lhj4utae le5p0ye3 p8zrgzvm tt8xd2xn mw4yctpw mpdn4nr2 qnz2jpws"></span></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7" style="flex-grow: 0; flex-shrink: 0;"><div class="g0rxnol2 p357zi0d kk3akd72 gndfcl4n ac2vgrno tddarlmj jbxl65f1 mnd5airb" onclick="javascript:download_doc_file(\''+obj.media_url+'\');"><span data-icon="audio-download" class=""><svg viewBox="0 0 34 34" height="34" width="34" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 34 34"><title>audio-download</title><path fill="currentColor" d="M17,2c8.3,0,15,6.7,15,15s-6.7,15-15,15S2,25.3,2,17S8.7,2,17,2 M17,1C8.2,1,1,8.2,1,17 s7.2,16,16,16s16-7.2,16-16S25.8,1,17,1L17,1z"></path><path fill="currentColor" d="M22.4,17.5h-3.2v-6.8c0-0.4-0.3-0.7-0.7-0.7h-3.2c-0.4,0-0.7,0.3-0.7,0.7v6.8h-3.2 c-0.6,0-0.8,0.4-0.4,0.8l5,5.3c0.5,0.7,1,0.5,1.5,0l5-5.3C23.2,17.8,23,17.5,22.4,17.5z"></path></svg></span></div></div></div></div></div><div class="lhggkp7q ou6eaia9 qw4steeu"><div class="gq1t1y46 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div role="button" tabindex="0" aria-label="Forward media" class="_1Gsa4 p357zi0d gndfcl4n ac2vgrno cxkis295 rqm6ogl5 i5tg98hk f9ovudaz przvwfww gx1rr48f f8jlpxt4 hnx8ox4h k17s6i4e ofejerhi ilbp7ui4 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb a27i2aag rtx6r8la e3b81npk oa9ii99z fb82vjfj"><span data-icon="forward-chat" class="r83rrh3w"><svg viewBox="0 0 25 25" height="25" width="25" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 25 25"><title>forward-chat</title><path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor" d="M14.248,6.973c0-0.614,0.741-0.921,1.174-0.488l5.131,5.136 c0.269,0.269,0.269,0.704,0,0.973l-5.131,5.136c-0.433,0.433-1.174,0.126-1.174-0.488v-2.319c-4.326,0-7.495,1.235-9.85,3.914 c-0.209,0.237-0.596,0.036-0.511-0.268c1.215-4.391,4.181-8.492,10.361-9.376V6.973z"></path></svg></span></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div></div></div><div class="p357zi0d g0rxnol2 blj1rie1 px10qoeu ltyqj8pj okbql4zm ex3gcxaf"></div></div></div></div>';
                    }
                    else if(obj.mess_type == "video")
                    {
                        var _file_type = obj.media_mime_type.split('/');
                        _html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj _3sxvM" data-id="'+obj.wamid+'"><div class="_3EyT- message-in focusable-list-item _1AOLJ _2UtSC _1jHIY"><span class=""></span><div class="UzMP7 _3XzVs _3m5cz"><span data-icon="tail-in" class="p0s8B"><svg viewBox="0 0 8 13" height="13" width="8" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 8 13"><title>tail-in</title><path opacity="0.13" fill="#0000000" d="M1.533,3.568L8,12.193V1H2.812 C1.042,1,0.474,2.156,1.533,3.568z"></path><path fill="currentColor" d="M1.533,2.568L8,11.193V0L2.812,0C1.042,0,0.474,1.156,1.533,2.568z"></path></svg></span><div class="_1BOF7 _2AOIt"><span aria-label="'+obj.profile_name+':"></span><div class="cm280p3y m3h9lho3 lna84pfr psacz3a6 rku33uoa mmw11n2j"><div role="button" tabindex="0" title="Download &quot;'+obj.media_url+'&quot;" class="cm280p3y p357zi0d f8m0rgwh elxb2u3l ln8gz9je gfz4du6o r7fjleex gtscxtjd tffp5ko5 l8fojup5 paxyh2gw"><div class="l8fojup5 paxyh2gw sfeitywo cqsf3vkf rcg4vxlo gfz4du6o r7fjleex aja0x350 ln8gz9je rrq4r3yd"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t r15c9g6i lqdozo90 igb3k0ri bavixdlz nntdgyy8"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7" style="flex-shrink: 0;"><div class="sxl192xd hbhfgwk1 fs6hn1up ekdr8vow icon-doc-generic"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 g0rxnol2 g3ewzqzm tt8xd2xn mpdn4nr2 spjzgwxb a3oefunm" style="flex-grow: 1;"><div class="gfz4du6o r7fjleex lhj4utae m1c2hokz c32ccnay suguakab aoi073rw"><span dir="auto" aria-label="" style="min-height: 0px;" class="_11JPr">'+obj.media_url+'</span></div><div class="e4p1bexh lak21jic ocd2b0bc f9ovudaz aa0kojfi gx1rr48f cr2cog7z sabn9a5k ekmn1tbb hys5s3z0 ktnphmnq hpb4froj tf9oak2v"><span data-meta-key="type" class="l7jjieqr gfz4du6o r7fjleex lhj4utae le5p0ye3 p8zrgzvm" title="'+_file_type[0].toUpperCase()+'">'+_file_type[0].toUpperCase()+'</span><span class="l7jjieqr gfz4du6o r7fjleex lhj4utae le5p0ye3 p8zrgzvm tt8xd2xn mw4yctpw mpdn4nr2 qnz2jpws"></span><span class="l7jjieqr gfz4du6o r7fjleex lhj4utae le5p0ye3 p8zrgzvm tt8xd2xn mw4yctpw mpdn4nr2 qnz2jpws"></span></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7" style="flex-grow: 0; flex-shrink: 0;"><div class="g0rxnol2 p357zi0d kk3akd72 gndfcl4n ac2vgrno tddarlmj jbxl65f1 mnd5airb" onclick="javascript:download_video_file(\''+obj.media_url+'\');"><span data-icon="audio-download" class=""><svg viewBox="0 0 34 34" height="34" width="34" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 34 34"><title>audio-download</title><path fill="currentColor" d="M17,2c8.3,0,15,6.7,15,15s-6.7,15-15,15S2,25.3,2,17S8.7,2,17,2 M17,1C8.2,1,1,8.2,1,17 s7.2,16,16,16s16-7.2,16-16S25.8,1,17,1L17,1z"></path><path fill="currentColor" d="M22.4,17.5h-3.2v-6.8c0-0.4-0.3-0.7-0.7-0.7h-3.2c-0.4,0-0.7,0.3-0.7,0.7v6.8h-3.2 c-0.6,0-0.8,0.4-0.4,0.8l5,5.3c0.5,0.7,1,0.5,1.5,0l5-5.3C23.2,17.8,23,17.5,22.4,17.5z"></path></svg></span></div></div></div></div></div><div class="lhggkp7q ou6eaia9 qw4steeu"><div class="gq1t1y46 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div role="button" tabindex="0" aria-label="Forward media" class="_1Gsa4 p357zi0d gndfcl4n ac2vgrno cxkis295 rqm6ogl5 i5tg98hk f9ovudaz przvwfww gx1rr48f f8jlpxt4 hnx8ox4h k17s6i4e ofejerhi ilbp7ui4 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb a27i2aag rtx6r8la e3b81npk oa9ii99z fb82vjfj"><span data-icon="forward-chat" class="r83rrh3w"><svg viewBox="0 0 25 25" height="25" width="25" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 25 25"><title>forward-chat</title><path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor" d="M14.248,6.973c0-0.614,0.741-0.921,1.174-0.488l5.131,5.136 c0.269,0.269,0.269,0.704,0,0.973l-5.131,5.136c-0.433,0.433-1.174,0.126-1.174-0.488v-2.319c-4.326,0-7.495,1.235-9.85,3.914 c-0.209,0.237-0.596,0.036-0.511-0.268c1.215-4.391,4.181-8.492,10.361-9.376V6.973z"></path></svg></span></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div></div></div><div class="p357zi0d g0rxnol2 blj1rie1 px10qoeu ltyqj8pj okbql4zm ex3gcxaf"></div></div></div></div>';
                    }
                    else if(obj.mess_type == "sticker")
                    {
                        _html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj" data-id="'+obj.wamid+'"><div class="message-in focusable-list-item _1AOLJ _2UtSC _1jHIY"><span class=""></span><div class="UzMP7 _2X3_g _3m5cz _1xSoX"><span data-icon="tail-in" class="p0s8B"><svg viewBox="0 0 8 13" height="13" width="8" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 8 13"><title>tail-in</title><path opacity="0.13" fill="#0000000" d="M1.533,3.568L8,12.193V1H2.812 C1.042,1,0.474,2.156,1.533,3.568z"></path><path fill="currentColor" d="M1.533,2.568L8,11.193V0L2.812,0C1.042,0,0.474,1.156,1.533,2.568z"></path></svg></span><div class=""><span aria-label="'+obj.profile_name+':"></span><div class="_3BWl9 _1qNn2 _9euzC"><div class="_1nCcB"><div class="gndfcl4n l8fojup5 paxyh2gw sfeitywo cqsf3vkf ajgl1lbb p357zi0d ac2vgrno laorhtua gfz4du6o r7fjleex g0rxnol2 _1C4yk"><span class="ZRhsD _2foMf"><img class="K1vBa _1aShU ZRhsD" draggable="false" src="'+_stic_path+obj.media_url+'" alt="Sticker with no label"></span></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 f8m0rgwh r15c9g6i"><div class="isfiuinm jht8oeb6 ocd2b0bc aa0kojfi mhcwslh8 atp9n7ve ltyqj8pj rq6dtfpq aokg6g0y nqm9sais lrpjbpgm k6sbqduh"><div class="gq1t1y46 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span></div></div><div class="dGYRy"><div class="p357zi0d g0rxnol2 blj1rie1 px10qoeu ltyqj8pj d97pnxop ex3gcxaf eo7hedw6"></div></div></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div></div></div></div></div></div>';
                    }
                    else if(obj.mess_type == "audio")
                    {
                        var _file_name = obj.media_url.split(';');
                        var _file_type = obj.media_mime_type.split('/');
                        
                        // _html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj _3sxvM" data-id="'+obj.wamid+'"><div class="_3EyT- message-in focusable-list-item _1AOLJ _2UtSC _1jHIY"><span class=""></span><div class="UzMP7 _3XzVs _3m5cz"><span data-icon="tail-in" class="p0s8B"><svg viewBox="0 0 8 13" height="13" width="8" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 8 13"><title>tail-in</title><path opacity="0.13" fill="#0000000" d="M1.533,3.568L8,12.193V1H2.812 C1.042,1,0.474,2.156,1.533,3.568z"></path><path fill="currentColor" d="M1.533,2.568L8,11.193V0L2.812,0C1.042,0,0.474,1.156,1.533,2.568z"></path></svg></span><div class="_1BOF7 _2AOIt"><span aria-label="'+obj.profile_name+':"></span><div class="cm280p3y m3h9lho3 lna84pfr psacz3a6 rku33uoa mmw11n2j"><div role="button" tabindex="0" title="Download &quot;'+_file_name[0]+'&quot;" class="cm280p3y p357zi0d f8m0rgwh elxb2u3l ln8gz9je gfz4du6o r7fjleex gtscxtjd tffp5ko5 l8fojup5 paxyh2gw"><div class="l8fojup5 paxyh2gw sfeitywo cqsf3vkf rcg4vxlo gfz4du6o r7fjleex aja0x350 ln8gz9je rrq4r3yd"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t r15c9g6i lqdozo90 igb3k0ri bavixdlz nntdgyy8"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7" style="flex-shrink: 0;"><div class="sxl192xd hbhfgwk1 fs6hn1up ekdr8vow icon-doc-generic"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 g0rxnol2 g3ewzqzm tt8xd2xn mpdn4nr2 spjzgwxb a3oefunm" style="flex-grow: 1;"><div class="gfz4du6o r7fjleex lhj4utae m1c2hokz c32ccnay suguakab aoi073rw"><span dir="auto" aria-label="" style="min-height: 0px;" class="_11JPr">'+_file_name[0]+'</span></div><div class="e4p1bexh lak21jic ocd2b0bc f9ovudaz aa0kojfi gx1rr48f cr2cog7z sabn9a5k ekmn1tbb hys5s3z0 ktnphmnq hpb4froj tf9oak2v"><span data-meta-key="type" class="l7jjieqr gfz4du6o r7fjleex lhj4utae le5p0ye3 p8zrgzvm" title="'+_file_type[0].toUpperCase()+'">'+_file_type[0].toUpperCase()+'</span><span class="l7jjieqr gfz4du6o r7fjleex lhj4utae le5p0ye3 p8zrgzvm tt8xd2xn mw4yctpw mpdn4nr2 qnz2jpws"></span><span class="l7jjieqr gfz4du6o r7fjleex lhj4utae le5p0ye3 p8zrgzvm tt8xd2xn mw4yctpw mpdn4nr2 qnz2jpws"></span></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7" style="flex-grow: 0; flex-shrink: 0;"><div class="g0rxnol2 p357zi0d kk3akd72 gndfcl4n ac2vgrno tddarlmj jbxl65f1 mnd5airb" onclick="javascript:download_audio_file(\''+obj.media_url+'\');"><span data-icon="audio-download" class=""><svg viewBox="0 0 34 34" height="34" width="34" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 34 34"><title>audio-download</title><path fill="currentColor" d="M17,2c8.3,0,15,6.7,15,15s-6.7,15-15,15S2,25.3,2,17S8.7,2,17,2 M17,1C8.2,1,1,8.2,1,17 s7.2,16,16,16s16-7.2,16-16S25.8,1,17,1L17,1z"></path><path fill="currentColor" d="M22.4,17.5h-3.2v-6.8c0-0.4-0.3-0.7-0.7-0.7h-3.2c-0.4,0-0.7,0.3-0.7,0.7v6.8h-3.2 c-0.6,0-0.8,0.4-0.4,0.8l5,5.3c0.5,0.7,1,0.5,1.5,0l5-5.3C23.2,17.8,23,17.5,22.4,17.5z"></path></svg></span></div></div></div></div></div><div class="lhggkp7q ou6eaia9 qw4steeu"><div class="gq1t1y46 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div role="button" tabindex="0" aria-label="Forward media" class="_1Gsa4 p357zi0d gndfcl4n ac2vgrno cxkis295 rqm6ogl5 i5tg98hk f9ovudaz przvwfww gx1rr48f f8jlpxt4 hnx8ox4h k17s6i4e ofejerhi ilbp7ui4 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb a27i2aag rtx6r8la e3b81npk oa9ii99z fb82vjfj"><span data-icon="forward-chat" class="r83rrh3w"><svg viewBox="0 0 25 25" height="25" width="25" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 25 25"><title>forward-chat</title><path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor" d="M14.248,6.973c0-0.614,0.741-0.921,1.174-0.488l5.131,5.136 c0.269,0.269,0.269,0.704,0,0.973l-5.131,5.136c-0.433,0.433-1.174,0.126-1.174-0.488v-2.319c-4.326,0-7.495,1.235-9.85,3.914 c-0.209,0.237-0.596,0.036-0.511-0.268c1.215-4.391,4.181-8.492,10.361-9.376V6.973z"></path></svg></span></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div></div></div><div class="p357zi0d g0rxnol2 blj1rie1 px10qoeu ltyqj8pj okbql4zm ex3gcxaf"></div></div></div></div>';
                        
                        _html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj _3sxvM" data-id="'+obj.wamid+'"><div class="_3EyT- message-in focusable-list-item _1AOLJ _2UtSC _1jHIY"><span class=""></span><div class="UzMP7 _3XzVs _3m5cz"><span data-icon="tail-in" class="p0s8B"><svg viewBox="0 0 8 13" height="13" width="8" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 8 13"><title>tail-in</title><path opacity="0.13" fill="#0000000" d="M1.533,3.568L8,12.193V1H2.812 C1.042,1,0.474,2.156,1.533,3.568z"></path><path fill="currentColor" d="M1.533,2.568L8,11.193V0L2.812,0C1.042,0,0.474,1.156,1.533,2.568z"></path></svg></span><div class="_1BOF7 _2AOIt"><span aria-label="'+obj.profile_name+':"></span><div class="cm280p3y m3h9lho3 lna84pfr psacz3a6 rku33uoa mmw11n2j"><div role="button" tabindex="0" title="Download &quot;'+_file_name[0]+'&quot;" class="cm280p3y p357zi0d f8m0rgwh elxb2u3l ln8gz9je gfz4du6o r7fjleex gtscxtjd tffp5ko5 l8fojup5 paxyh2gw"><div class="l8fojup5 paxyh2gw sfeitywo cqsf3vkf rcg4vxlo gfz4du6o r7fjleex aja0x350 ln8gz9je rrq4r3yd"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t r15c9g6i lqdozo90 igb3k0ri bavixdlz nntdgyy8"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 g0rxnol2 g3ewzqzm tt8xd2xn mpdn4nr2 spjzgwxb" style="flex-grow: 1;"><audio controls="controls" style="width:230px;"><source src="'+_audio_path+obj.media_url+'" type="'+obj.media_mime_type+'"></audio></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7" style="flex-grow: 0; flex-shrink: 0;"><div class="g0rxnol2 p357zi0d kk3akd72 gndfcl4n ac2vgrno tddarlmj jbxl65f1 mnd5airb" onclick="javascript:download_audio_file(\''+obj.media_url+'\');"><span data-icon="audio-download" class=""><svg viewBox="0 0 34 34" height="34" width="34" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 34 34"><title>audio-download</title><path fill="currentColor" d="M17,2c8.3,0,15,6.7,15,15s-6.7,15-15,15S2,25.3,2,17S8.7,2,17,2 M17,1C8.2,1,1,8.2,1,17 s7.2,16,16,16s16-7.2,16-16S25.8,1,17,1L17,1z"></path><path fill="currentColor" d="M22.4,17.5h-3.2v-6.8c0-0.4-0.3-0.7-0.7-0.7h-3.2c-0.4,0-0.7,0.3-0.7,0.7v6.8h-3.2 c-0.6,0-0.8,0.4-0.4,0.8l5,5.3c0.5,0.7,1,0.5,1.5,0l5-5.3C23.2,17.8,23,17.5,22.4,17.5z"></path></svg></span></div></div></div></div></div><div class="lhggkp7q ou6eaia9 qw4steeu"><div class="gq1t1y46 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div role="button" tabindex="0" aria-label="Forward media" class="_1Gsa4 p357zi0d gndfcl4n ac2vgrno cxkis295 rqm6ogl5 i5tg98hk f9ovudaz przvwfww gx1rr48f f8jlpxt4 hnx8ox4h k17s6i4e ofejerhi ilbp7ui4 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb a27i2aag rtx6r8la e3b81npk oa9ii99z fb82vjfj"><span data-icon="forward-chat" class="r83rrh3w"><svg viewBox="0 0 25 25" height="25" width="25" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 25 25"><title>forward-chat</title><path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor" d="M14.248,6.973c0-0.614,0.741-0.921,1.174-0.488l5.131,5.136 c0.269,0.269,0.269,0.704,0,0.973l-5.131,5.136c-0.433,0.433-1.174,0.126-1.174-0.488v-2.319c-4.326,0-7.495,1.235-9.85,3.914 c-0.209,0.237-0.596,0.036-0.511-0.268c1.215-4.391,4.181-8.492,10.361-9.376V6.973z"></path></svg></span></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div></div></div><div class="p357zi0d g0rxnol2 blj1rie1 px10qoeu ltyqj8pj okbql4zm ex3gcxaf"></div></div></div></div>';
                    }
                    else if(obj.mess_type == "location")
                    {
                        _html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj" data-id="'+obj.wamid+'"><div class="_3EyT- message-in focusable-list-item _1AOLJ _2UtSC _1jHIY"><span class=""></span><div class="UzMP7 _1wK4d _3m5cz"><span data-icon="tail-in" class="p0s8B"><svg viewBox="0 0 8 13" height="13" width="8" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 8 13"><title>tail-in</title><path opacity="0.13" fill="#0000000" d="M1.533,3.568L8,12.193V1H2.812 C1.042,1,0.474,2.156,1.533,3.568z"></path><path fill="currentColor" d="M1.533,2.568L8,11.193V0L2.812,0C1.042,0,0.474,1.156,1.533,2.568z"></path></svg></span><div class="_1BOF7 _2AOIt"><span aria-label="'+obj.profile_name+':"></span><div><div class="g0rxnol2 k9zdc5o0 ocd2b0bc folpon7g aa0kojfi snweb893 copyable-text" data-pre-plain-text="'+obj.profile_name+': "><div style="height: 150px;" class="g0rxnol2 p357zi0d gndfcl4n ac2vgrno gfz4du6o r7fjleex l8fojup5 paxyh2gw sfeitywo cqsf3vkf _11JPr selectable-text copyable-text" data-plain-text="https://maps.google.com/maps/search/'+obj.loc_name+'/@'+obj.loc_lat+','+obj.loc_long+',17z?hl=en"><a rel="noopener noreferrer" class="r8dz3 edeob0r2" href="https://maps.google.com/maps/search/'+obj.loc_name+'/@'+obj.loc_lat+','+obj.loc_long+',17z?hl=en" target="_blank" aria-label="Open map location"><span data-icon="map-placeholder" class="l7jjieqr fewfhwl7"><svg viewBox="0 0 580 320" height="320" width="580" preserveAspectRatio="xMidYMid meet" class="" version="1.1"><title>ic_tempmap</title><desc>Created with Sketch.</desc><defs></defs><g id="ic_tempmap" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect id="Rectangle-6" fill="#EAEAEA" x="0" y="112" width="358" height="208"></rect><path d="M12.5,541 C-148.598871,541 -281,449.869854 -281,334 C-281,218.130146 -148.598871,127 12.5,127 C173.598871,127 306,218.130146 306,334 C306,449.869854 173.598871,541 12.5,541 Z M12.5,509 C157.919165,509 274,429.102921 274,334 C274,238.897079 157.919165,159 12.5,159 C-132.919165,159 -249,238.897079 -249,334 C-249,429.102921 -132.919165,509 12.5,509 Z" id="Oval-3" fill="#FFF1B6" fill-rule="nonzero"></path><polygon id="Rectangle-6" fill="#CBE6A3" points="6.37225587e-14 0 358 0 358 80 6.37225587e-14 80"></polygon><polygon id="Rectangle-6" fill="#8CCEFF" points="390 -2.82320336e-13 580 -2.82320336e-13 580 80 390 80"></polygon><rect id="Rectangle-6" fill="#F0E0C9" x="391" y="112" width="190" height="59"></rect><rect id="Rectangle-6" fill="#F0E0C9" x="391" y="203" width="110" height="117"></rect><rect id="Rectangle-6" fill="#F0E0C9" x="534" y="203" width="46" height="117"></rect><rect id="Rectangle" fill="#FFF1B6" x="0" y="80" width="580" height="32"></rect><rect id="Rectangle" fill="#FFF1B6" x="391" y="171" width="190" height="32"></rect><rect id="Rectangle" fill="#FFF1B6" x="358" y="0" width="33" height="320"></rect><rect id="Rectangle" fill="#FFF1B6" x="501" y="171" width="33" height="149"></rect></g></svg></span></a></div><div class="cm280p3y k9zdc5o0 ljrqcn24 esbfogcw jfqm35v0 ckm995li mhcwslh8"><div class="_21Ahp"><a dir="auto" href="'+obj.loc_url+'" target="_blank" title="'+obj.loc_name+'" class="f804f6gw gfz4du6o r7fjleex f8jlpxt4 m1e7cby3 lhj4utae le5p0ye3 _11JPr selectable-text copyable-text" data-plain-text="'+obj.loc_name+' '+obj.loc_url+'">'+obj.loc_name+'</a><div title="'+obj.loc_add+'" class="dsh4tgtl _11JPr selectable-text copyable-text">'+obj.loc_add+'</div><span class=""><span class="o38k74y6 i86elurf neme6l2y kojwoqec bbl9m3t3 i5tg98hk jfqm35v0 przvwfww bdbt56hn cr2cog7z" aria-hidden="true"><span class="tvf2evcx oq44ahr5">'+noSeconds+'</span></span></span></div></div><div class="lhggkp7q fz4q5utg lrw9n60e b9fczbqn"><div class="gq1t1y46 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div role="button" tabindex="0" aria-label="Forward media" class="_1Gsa4 p357zi0d gndfcl4n ac2vgrno cxkis295 rqm6ogl5 i5tg98hk f9ovudaz przvwfww gx1rr48f f8jlpxt4 hnx8ox4h k17s6i4e ofejerhi ilbp7ui4 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb a27i2aag rtx6r8la e3b81npk oa9ii99z fb82vjfj"><span data-icon="forward-chat" class="r83rrh3w"><svg viewBox="0 0 25 25" height="25" width="25" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 25 25"><title>forward-chat</title><path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor" d="M14.248,6.973c0-0.614,0.741-0.921,1.174-0.488l5.131,5.136 c0.269,0.269,0.269,0.704,0,0.973l-5.131,5.136c-0.433,0.433-1.174,0.126-1.174-0.488v-2.319c-4.326,0-7.495,1.235-9.85,3.914 c-0.209,0.237-0.596,0.036-0.511-0.268c1.215-4.391,4.181-8.492,10.361-9.376V6.973z"></path></svg></span></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div></div></div><div class="p357zi0d g0rxnol2 blj1rie1 px10qoeu ltyqj8pj okbql4zm ex3gcxaf"></div></div></div></div>';
                    }
          		}
          		else
          		{
          		    _pro_name = obj.profile_name;
          			_dt = new Date(obj.timestamp);
					let newTime = _dt.toLocaleTimeString('en-US');
					let hour = newTime.split(":")[0];
					let amPm = newTime.split(" ")[1];
					let seconds = newTime.split(":")[2].replace(amPm,'');

					let noSeconds = newTime.replace(":"+seconds,' ');

					if(parseInt(hour)<9){
					    noSeconds= "0"+noSeconds;
					}

					let _svg_icon = '';
					// message status.
					if(obj.is_read >= 1)
					{
						_svg_icon = '<span aria-label=" Read " data-icon="msg-dblcheck" class="ajgik1ph"><svg viewBox="0 0 16 11" height="11" width="16" preserveAspectRatio="xMidYMid meet" class="" fill="none"><title>msg-dblcheck</title><path d="M11.0714 0.652832C10.991 0.585124 10.8894 0.55127 10.7667 0.55127C10.6186 0.55127 10.4916 0.610514 10.3858 0.729004L4.19688 8.36523L1.79112 6.09277C1.7488 6.04622 1.69802 6.01025 1.63877 5.98486C1.57953 5.95947 1.51817 5.94678 1.45469 5.94678C1.32351 5.94678 1.20925 5.99544 1.11192 6.09277L0.800883 6.40381C0.707784 6.49268 0.661235 6.60482 0.661235 6.74023C0.661235 6.87565 0.707784 6.98991 0.800883 7.08301L3.79698 10.0791C3.94509 10.2145 4.11224 10.2822 4.29844 10.2822C4.40424 10.2822 4.5058 10.259 4.60313 10.2124C4.70046 10.1659 4.78086 10.1003 4.84434 10.0156L11.4903 1.59863C11.5623 1.5013 11.5982 1.40186 11.5982 1.30029C11.5982 1.14372 11.5348 1.01888 11.4078 0.925781L11.0714 0.652832ZM8.6212 8.32715C8.43077 8.20866 8.2488 8.09017 8.0753 7.97168C7.99489 7.89128 7.8891 7.85107 7.75791 7.85107C7.6098 7.85107 7.4892 7.90397 7.3961 8.00977L7.10411 8.33984C7.01947 8.43717 6.97715 8.54508 6.97715 8.66357C6.97715 8.79476 7.0237 8.90902 7.1168 9.00635L8.1959 10.0791C8.33132 10.2145 8.49636 10.2822 8.69102 10.2822C8.79681 10.2822 8.89838 10.259 8.99571 10.2124C9.09304 10.1659 9.17556 10.1003 9.24327 10.0156L15.8639 1.62402C15.9358 1.53939 15.9718 1.43994 15.9718 1.32568C15.9718 1.1818 15.9125 1.05697 15.794 0.951172L15.4386 0.678223C15.3582 0.610514 15.2587 0.57666 15.1402 0.57666C14.9964 0.57666 14.8715 0.635905 14.7657 0.754395L8.6212 8.32715Z" fill="currentColor"></path></svg></span>';
					}
					else if(obj.is_delivered >= 1)
					{
						_svg_icon = '<span aria-label=" Delivered " data-icon="msg-dblcheck" class=""><svg viewBox="0 0 16 11" height="11" width="16" preserveAspectRatio="xMidYMid meet" class="" fill="none"><title>msg-dblcheck</title><path d="M11.0714 0.652832C10.991 0.585124 10.8894 0.55127 10.7667 0.55127C10.6186 0.55127 10.4916 0.610514 10.3858 0.729004L4.19688 8.36523L1.79112 6.09277C1.7488 6.04622 1.69802 6.01025 1.63877 5.98486C1.57953 5.95947 1.51817 5.94678 1.45469 5.94678C1.32351 5.94678 1.20925 5.99544 1.11192 6.09277L0.800883 6.40381C0.707784 6.49268 0.661235 6.60482 0.661235 6.74023C0.661235 6.87565 0.707784 6.98991 0.800883 7.08301L3.79698 10.0791C3.94509 10.2145 4.11224 10.2822 4.29844 10.2822C4.40424 10.2822 4.5058 10.259 4.60313 10.2124C4.70046 10.1659 4.78086 10.1003 4.84434 10.0156L11.4903 1.59863C11.5623 1.5013 11.5982 1.40186 11.5982 1.30029C11.5982 1.14372 11.5348 1.01888 11.4078 0.925781L11.0714 0.652832ZM8.6212 8.32715C8.43077 8.20866 8.2488 8.09017 8.0753 7.97168C7.99489 7.89128 7.8891 7.85107 7.75791 7.85107C7.6098 7.85107 7.4892 7.90397 7.3961 8.00977L7.10411 8.33984C7.01947 8.43717 6.97715 8.54508 6.97715 8.66357C6.97715 8.79476 7.0237 8.90902 7.1168 9.00635L8.1959 10.0791C8.33132 10.2145 8.49636 10.2822 8.69102 10.2822C8.79681 10.2822 8.89838 10.259 8.99571 10.2124C9.09304 10.1659 9.17556 10.1003 9.24327 10.0156L15.8639 1.62402C15.9358 1.53939 15.9718 1.43994 15.9718 1.32568C15.9718 1.1818 15.9125 1.05697 15.794 0.951172L15.4386 0.678223C15.3582 0.610514 15.2587 0.57666 15.1402 0.57666C14.9964 0.57666 14.8715 0.635905 14.7657 0.754395L8.6212 8.32715Z" fill="currentColor"></path></svg></span>';
					}
					else
					{
						_svg_icon = '<span aria-label=" Sent " data-icon="msg-check" class=""><svg viewBox="0 0 12 11" height="11" width="16" preserveAspectRatio="xMidYMid meet" class="" fill="none"><title>msg-check</title><path d="M11.1549 0.652832C11.0745 0.585124 10.9729 0.55127 10.8502 0.55127C10.7021 0.55127 10.5751 0.610514 10.4693 0.729004L4.28038 8.36523L1.87461 6.09277C1.8323 6.04622 1.78151 6.01025 1.72227 5.98486C1.66303 5.95947 1.60166 5.94678 1.53819 5.94678C1.407 5.94678 1.29275 5.99544 1.19541 6.09277L0.884379 6.40381C0.79128 6.49268 0.744731 6.60482 0.744731 6.74023C0.744731 6.87565 0.79128 6.98991 0.884379 7.08301L3.88047 10.0791C4.02859 10.2145 4.19574 10.2822 4.38194 10.2822C4.48773 10.2822 4.58929 10.259 4.68663 10.2124C4.78396 10.1659 4.86436 10.1003 4.92784 10.0156L11.5738 1.59863C11.6458 1.5013 11.6817 1.40186 11.6817 1.30029C11.6817 1.14372 11.6183 1.01888 11.4913 0.925781L11.1549 0.652832Z" fill="currentcolor"></path></svg></span>';
					}

          			if(obj.mess_type == "text")
          			{
          				_html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj" data-id="'+obj.wamid+'"><div class="message-out focusable-list-item _1AOLJ _1jHIY"><span class=""></span><div class="UzMP7 _1uv-a _3m5cz"><span data-icon="tail-out" class="p0s8B"><svg viewBox="0 0 8 13" height="13" width="8" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 8 13"><title>tail-out</title><path opacity="0.13" d="M5.188,1H0v11.193l6.467-8.625 C7.526,2.156,6.958,1,5.188,1z"></path><path fill="currentColor" d="M5.188,0H0v11.193l6.467-8.625C7.526,1.156,6.958,0,5.188,0z"></path></svg></span><div class="_1BOF7 _2AOIt"><span aria-label="You:"></span><div><div class="cm280p3y to2l77zo n1yiu2zv ft2m32mm oq31bsqd e1yunedv"><div class="copyable-text" data-pre-plain-text="'+obj.profile_name+': "><div class="_21Ahp"><span dir="ltr" aria-label="" style="min-height: 0px;" class="_11JPr selectable-text copyable-text"><span>'+obj.text_message+'</span></span><span class=""><span class="o38k74y6 i86elurf neme6l2y kojwoqec bbl9m3t3 i5tg98hk jfqm35v0 przvwfww bdbt56hn cr2cog7z" aria-hidden="true"><span class="tvf2evcx oq44ahr5 qg8w82as"></span><span class="tvf2evcx oq44ahr5">'+noSeconds+'</span></span></span></div></div><div class="g0rxnol2 g2bpp9au faxx4fbg aja0i6dq jnwc1y2a bn7x0pqn qnz2jpws"><div class="gq1t1y46 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n" role="button"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span><div class="do8e0lj9 l7jjieqr k6y3xtnu">'+_svg_icon+'</div></div></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 kcgo1i74 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div></div></div><div class="p357zi0d g0rxnol2 blj1rie1 px10qoeu ltyqj8pj b4u6kxhc rwlvdxyg"></div></div></div></div>';
          			}
          			else if(obj.mess_type == "image")
          			{
						var t_w = 340; var t_h = 330;

						// custom div logic
						var v_fact = t_h/obj.img_width; 
						var h_fact = t_w/obj.img_height;
						var im_fact = Math.min(v_fact, h_fact);
						var new_height = obj.img_height * im_fact;
						var new_width = obj.img_width * im_fact;


						_html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj" data-id="'+obj.wamid+'"><div class="_3EyT- message-out focusable-list-item _1AOLJ _2UtSC _1jHIY"><span class=""></span><div class="UzMP7 _27hEJ"><div class="_1BOF7 _2AOIt"><span aria-label="You:"></span><div class="cm280p3y ktbp76dp ocd2b0bc folpon7g aa0kojfi snweb893 g0rxnol2 jnl3jror"><div><div class="gndfcl4n l8fojup5 paxyh2gw sfeitywo cqsf3vkf p357zi0d ac2vgrno laorhtua gfz4du6o r7fjleex g0rxnol2" style="width: '+new_width+'px; height: '+new_height+'px;" role="button" tabindex="0" aria-label="Open Picture"><span class=""></span><div class="g0rxnol2 ln8gz9je ppled2lx"><div class="lhggkp7q jnl3jror p357zi0d gndfcl4n ac2vgrno ln8gz9je ppled2lx"><img src="'+_img_path+obj.media_url+'" class="jciay5ix tvf2evcx oq44ahr5 lb5m6g5c fsmudgz7" style="width: 100%;"></div><div class="lhggkp7q jnl3jror p357zi0d gndfcl4n ac2vgrno ln8gz9je ppled2lx"><img src="'+_img_path+obj.media_url+'" class="jciay5ix tvf2evcx oq44ahr5 lb5m6g5c osz0hll6 nq7eualt em5jvqoa a21kwdn3" onclick="javascript:open_image_file(\''+obj.media_url+'\',\''+obj.profile_name+'\','+obj.img_width+','+obj.img_height+',\'O\');" style="width: 100%;"></div></div><div class="lhggkp7q jxacihee tkdu00h0 b9fczbqn ln8gz9je he7yjufn e1lnay39"></div></div><div class="dpkuihx7 lhggkp7q j2mzdvlq b9fczbqn"><div class="pp8r7oc8 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n" role="button"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span><div class="do8e0lj9 l7jjieqr k6y3xtnu">'+_svg_icon+'</div></div></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 kcgo1i74 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div role="button" tabindex="0" aria-label="Forward media" class="_1Gsa4 p357zi0d gndfcl4n ac2vgrno cxkis295 rqm6ogl5 i5tg98hk f9ovudaz przvwfww gx1rr48f f8jlpxt4 hnx8ox4h k17s6i4e ofejerhi ilbp7ui4 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb a27i2aag rtx6r8la e3b81npk oa9ii99z fb82vjfj"><span data-icon="forward-chat" class="r83rrh3w"><svg viewBox="0 0 25 25" height="25" width="25" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 25 25"><title>forward-chat</title><path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor" d="M14.248,6.973c0-0.614,0.741-0.921,1.174-0.488l5.131,5.136 c0.269,0.269,0.269,0.704,0,0.973l-5.131,5.136c-0.433,0.433-1.174,0.126-1.174-0.488v-2.319c-4.326,0-7.495,1.235-9.85,3.914 c-0.209,0.237-0.596,0.036-0.511-0.268c1.215-4.391,4.181-8.492,10.361-9.376V6.973z"></path></svg></span></div></div></div></div><div class="p357zi0d g0rxnol2 cvsrm5e1 px10qoeu ltyqj8pj b4u6kxhc rwlvdxyg"></div></div></div></div>';
          			}
          			else if(obj.mess_type == "document")
          			{
          			    var _file_type = obj.media_mime_type.split('/');
          			    _html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj" data-id="'+obj.wamid+'"><div class="_3EyT- message-out focusable-list-item _1AOLJ _2UtSC _1jHIY"><span class=""></span><div class="UzMP7 _3XzVs"><div class="_1BOF7 _2AOIt"><span aria-label="You:"></span><div class="cm280p3y m3h9lho3 lna84pfr psacz3a6 rku33uoa mmw11n2j"><div role="button" tabindex="0" title="Download &quot;'+obj.media_url+'&quot;" class="cm280p3y p357zi0d f8m0rgwh elxb2u3l ln8gz9je gfz4du6o r7fjleex gtscxtjd tffp5ko5 l8fojup5 paxyh2gw"><div class="l8fojup5 paxyh2gw sfeitywo cqsf3vkf rcg4vxlo gfz4du6o r7fjleex aja0x350 ln8gz9je s0eflmyh"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t r15c9g6i lqdozo90 igb3k0ri bavixdlz nntdgyy8"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7" style="flex-shrink: 0;"><div class="sxl192xd hbhfgwk1 fs6hn1up ekdr8vow icon-doc-generic"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 g0rxnol2 g3ewzqzm tt8xd2xn mpdn4nr2 spjzgwxb a3oefunm" style="flex-grow: 1;"><div class="gfz4du6o r7fjleex lhj4utae m1c2hokz c32ccnay suguakab aoi073rw"><span dir="auto" aria-label="" style="min-height: 0px;" class="_11JPr">'+obj.media_url+'</span></div><div class="e4p1bexh lak21jic ocd2b0bc f9ovudaz aa0kojfi gx1rr48f cr2cog7z sabn9a5k ekmn1tbb hys5s3z0 ktnphmnq hpb4froj tf9oak2v"><span data-meta-key="type" class="l7jjieqr gfz4du6o r7fjleex lhj4utae le5p0ye3" title="'+_file_type[1].toUpperCase()+'">'+_file_type[1].toUpperCase()+'</span></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7" style="flex-grow: 0; flex-shrink: 0;"><div class="g0rxnol2 p357zi0d kk3akd72 gndfcl4n ac2vgrno tddarlmj jbxl65f1 mnd5airb" onclick="javascript:download_doc_file(\''+obj.media_url+'\');"><span data-icon="audio-download" class=""><svg viewBox="0 0 34 34" height="34" width="34" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 34 34"><title>audio-download</title><path fill="currentColor" d="M17,2c8.3,0,15,6.7,15,15s-6.7,15-15,15S2,25.3,2,17S8.7,2,17,2 M17,1C8.2,1,1,8.2,1,17 s7.2,16,16,16s16-7.2,16-16S25.8,1,17,1L17,1z"></path><path fill="currentColor" d="M22.4,17.5h-3.2v-6.8c0-0.4-0.3-0.7-0.7-0.7h-3.2c-0.4,0-0.7,0.3-0.7,0.7v6.8h-3.2 c-0.6,0-0.8,0.4-0.4,0.8l5,5.3c0.5,0.7,1,0.5,1.5,0l5-5.3C23.2,17.8,23,17.5,22.4,17.5z"></path></svg></span></div></div></div></div></div><div class="lhggkp7q ou6eaia9 qw4steeu"><div class="gq1t1y46 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n" role="button"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span><div class="do8e0lj9 l7jjieqr k6y3xtnu">'+_svg_icon+'</div></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 kcgo1i74 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div role="button" tabindex="0" aria-label="Forward media" class="_1Gsa4 p357zi0d gndfcl4n ac2vgrno cxkis295 rqm6ogl5 i5tg98hk f9ovudaz przvwfww gx1rr48f f8jlpxt4 hnx8ox4h k17s6i4e ofejerhi ilbp7ui4 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb a27i2aag rtx6r8la e3b81npk oa9ii99z fb82vjfj"><span data-icon="forward-chat" class="r83rrh3w"><svg viewBox="0 0 25 25" height="25" width="25" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 25 25"><title>forward-chat</title><path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor" d="M14.248,6.973c0-0.614,0.741-0.921,1.174-0.488l5.131,5.136 c0.269,0.269,0.269,0.704,0,0.973l-5.131,5.136c-0.433,0.433-1.174,0.126-1.174-0.488v-2.319c-4.326,0-7.495,1.235-9.85,3.914 c-0.209,0.237-0.596,0.036-0.511-0.268c1.215-4.391,4.181-8.492,10.361-9.376V6.973z"></path></svg></span></div></div></div></div><div class="p357zi0d g0rxnol2 blj1rie1 px10qoeu ltyqj8pj b4u6kxhc rwlvdxyg"></div></div></div></div>';
          			}
          			else if(obj.mess_type == "video")
          			{
          			    var _file_type = obj.media_mime_type.split('/');
          			    _html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj" data-id="'+obj.wamid+'"><div class="_3EyT- message-out focusable-list-item _1AOLJ _2UtSC _1jHIY"><span class=""></span><div class="UzMP7 _3XzVs"><div class="_1BOF7 _2AOIt"><span aria-label="You:"></span><div class="cm280p3y m3h9lho3 lna84pfr psacz3a6 rku33uoa mmw11n2j"><div role="button" tabindex="0" title="Download &quot;'+obj.media_url+'&quot;" class="cm280p3y p357zi0d f8m0rgwh elxb2u3l ln8gz9je gfz4du6o r7fjleex gtscxtjd tffp5ko5 l8fojup5 paxyh2gw"><div class="l8fojup5 paxyh2gw sfeitywo cqsf3vkf rcg4vxlo gfz4du6o r7fjleex aja0x350 ln8gz9je s0eflmyh"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t r15c9g6i lqdozo90 igb3k0ri bavixdlz nntdgyy8"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7" style="flex-shrink: 0;"><div class="sxl192xd hbhfgwk1 fs6hn1up ekdr8vow icon-doc-generic"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 g0rxnol2 g3ewzqzm tt8xd2xn mpdn4nr2 spjzgwxb a3oefunm" style="flex-grow: 1;"><div class="gfz4du6o r7fjleex lhj4utae m1c2hokz c32ccnay suguakab aoi073rw"><span dir="auto" aria-label="" style="min-height: 0px;" class="_11JPr">'+obj.media_url+'</span></div><div class="e4p1bexh lak21jic ocd2b0bc f9ovudaz aa0kojfi gx1rr48f cr2cog7z sabn9a5k ekmn1tbb hys5s3z0 ktnphmnq hpb4froj tf9oak2v"><span data-meta-key="type" class="l7jjieqr gfz4du6o r7fjleex lhj4utae le5p0ye3" title="'+_file_type[0].toUpperCase()+'">'+_file_type[0].toUpperCase()+'</span></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7" style="flex-grow: 0; flex-shrink: 0;"><div class="g0rxnol2 p357zi0d kk3akd72 gndfcl4n ac2vgrno tddarlmj jbxl65f1 mnd5airb" onclick="javascript:download_doc_file(\''+obj.media_url+'\');"><span data-icon="audio-download" class=""><svg viewBox="0 0 34 34" height="34" width="34" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 34 34"><title>audio-download</title><path fill="currentColor" d="M17,2c8.3,0,15,6.7,15,15s-6.7,15-15,15S2,25.3,2,17S8.7,2,17,2 M17,1C8.2,1,1,8.2,1,17 s7.2,16,16,16s16-7.2,16-16S25.8,1,17,1L17,1z"></path><path fill="currentColor" d="M22.4,17.5h-3.2v-6.8c0-0.4-0.3-0.7-0.7-0.7h-3.2c-0.4,0-0.7,0.3-0.7,0.7v6.8h-3.2 c-0.6,0-0.8,0.4-0.4,0.8l5,5.3c0.5,0.7,1,0.5,1.5,0l5-5.3C23.2,17.8,23,17.5,22.4,17.5z"></path></svg></span></div></div></div></div></div><div class="lhggkp7q ou6eaia9 qw4steeu"><div class="gq1t1y46 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n" role="button"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span><div class="do8e0lj9 l7jjieqr k6y3xtnu">'+_svg_icon+'</div></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 kcgo1i74 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div role="button" tabindex="0" aria-label="Forward media" class="_1Gsa4 p357zi0d gndfcl4n ac2vgrno cxkis295 rqm6ogl5 i5tg98hk f9ovudaz przvwfww gx1rr48f f8jlpxt4 hnx8ox4h k17s6i4e ofejerhi ilbp7ui4 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb a27i2aag rtx6r8la e3b81npk oa9ii99z fb82vjfj"><span data-icon="forward-chat" class="r83rrh3w"><svg viewBox="0 0 25 25" height="25" width="25" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 25 25"><title>forward-chat</title><path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor" d="M14.248,6.973c0-0.614,0.741-0.921,1.174-0.488l5.131,5.136 c0.269,0.269,0.269,0.704,0,0.973l-5.131,5.136c-0.433,0.433-1.174,0.126-1.174-0.488v-2.319c-4.326,0-7.495,1.235-9.85,3.914 c-0.209,0.237-0.596,0.036-0.511-0.268c1.215-4.391,4.181-8.492,10.361-9.376V6.973z"></path></svg></span></div></div></div></div><div class="p357zi0d g0rxnol2 blj1rie1 px10qoeu ltyqj8pj b4u6kxhc rwlvdxyg"></div></div></div></div>';
          			}
          			else if(obj.mess_type == "sticker")
          			{
          			    _html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj" data-id="'+obj.wamid+'"><div class="message-out focusable-list-item _1AOLJ _2UtSC _1jHIY"><span class=""></span><div class="UzMP7 _2X3_g _3m5cz _1xSoX"><span data-icon="tail-out" class="p0s8B"><svg viewBox="0 0 8 13" height="13" width="8" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 8 13"><title>tail-out</title><path opacity="0.13" d="M5.188,1H0v11.193l6.467-8.625 C7.526,2.156,6.958,1,5.188,1z"></path><path fill="currentColor" d="M5.188,0H0v11.193l6.467-8.625C7.526,1.156,6.958,0,5.188,0z"></path></svg></span><div class=""><span aria-label="You:"></span><div class="_3BWl9 _1qNn2 _9euzC"><div class="_1nCcB"><div class="gndfcl4n l8fojup5 paxyh2gw sfeitywo cqsf3vkf ajgl1lbb p357zi0d ac2vgrno laorhtua gfz4du6o r7fjleex g0rxnol2 _1C4yk"><span class="ZRhsD _2foMf"><img class="K1vBa _1aShU ZRhsD" draggable="false" src="'+_stic_path+obj.media_url+'" alt="Sticker with no label"></span></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 f8m0rgwh r15c9g6i"><div class="isfiuinm bntscc16 ocd2b0bc aa0kojfi mhcwslh8 atp9n7ve ltyqj8pj rq6dtfpq aokg6g0y nqm9sais lrpjbpgm k6sbqduh"><div class="gq1t1y46 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n" role="button"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span><div class="do8e0lj9 l7jjieqr k6y3xtnu">'+_svg_icon+'</div></div></div><div class="dGYRy"><div class="p357zi0d g0rxnol2 blj1rie1 px10qoeu ltyqj8pj eo7hedw6 rwlvdxyg d97pnxop"></div></div></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 kcgo1i74 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div></div></div></div></div></div>';
          			}
          			else if(obj.mess_type == "audio")
          			{
          			    var _file_name = obj.media_url.split(';');
          			    var _file_type = obj.media_mime_type.split('/');
          			    _html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj" data-id="'+obj.wamid+'"><div class="_3EyT- message-out focusable-list-item _1AOLJ _2UtSC _1jHIY"><span class=""></span><div class="UzMP7 _3XzVs"><div class="_1BOF7 _2AOIt"><span aria-label="You:"></span><div class="cm280p3y m3h9lho3 lna84pfr psacz3a6 rku33uoa mmw11n2j"><div role="button" tabindex="0" title="Download &quot;'+_file_name[0]+'&quot;" class="cm280p3y p357zi0d f8m0rgwh elxb2u3l ln8gz9je gfz4du6o r7fjleex gtscxtjd tffp5ko5 l8fojup5 paxyh2gw"><div class="l8fojup5 paxyh2gw sfeitywo cqsf3vkf rcg4vxlo gfz4du6o r7fjleex aja0x350 ln8gz9je s0eflmyh"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 fhf7t426 sap93d0t r15c9g6i lqdozo90 igb3k0ri bavixdlz nntdgyy8"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 g0rxnol2 g3ewzqzm tt8xd2xn mpdn4nr2 spjzgwxb" style="flex-grow: 1;"><audio controls="controls" style="width:230px;"><source src="'+_audio_path+obj.media_url+'" type="'+obj.media_mime_type+'"></audio></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7" style="flex-grow: 0; flex-shrink: 0;"><div class="g0rxnol2 p357zi0d kk3akd72 gndfcl4n ac2vgrno tddarlmj jbxl65f1 mnd5airb" onclick="javascript:download_audio_file(\''+obj.media_url+'\');"><span data-icon="audio-download" class=""><svg viewBox="0 0 34 34" height="34" width="34" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 34 34"><title>audio-download</title><path fill="currentColor" d="M17,2c8.3,0,15,6.7,15,15s-6.7,15-15,15S2,25.3,2,17S8.7,2,17,2 M17,1C8.2,1,1,8.2,1,17 s7.2,16,16,16s16-7.2,16-16S25.8,1,17,1L17,1z"></path><path fill="currentColor" d="M22.4,17.5h-3.2v-6.8c0-0.4-0.3-0.7-0.7-0.7h-3.2c-0.4,0-0.7,0.3-0.7,0.7v6.8h-3.2 c-0.6,0-0.8,0.4-0.4,0.8l5,5.3c0.5,0.7,1,0.5,1.5,0l5-5.3C23.2,17.8,23,17.5,22.4,17.5z"></path></svg></span></div></div></div></div></div><div class="lhggkp7q ou6eaia9 qw4steeu"><div class="gq1t1y46 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n" role="button"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span><div class="do8e0lj9 l7jjieqr k6y3xtnu">'+_svg_icon+'</div></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 kcgo1i74 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div role="button" tabindex="0" aria-label="Forward media" class="_1Gsa4 p357zi0d gndfcl4n ac2vgrno cxkis295 rqm6ogl5 i5tg98hk f9ovudaz przvwfww gx1rr48f f8jlpxt4 hnx8ox4h k17s6i4e ofejerhi ilbp7ui4 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb a27i2aag rtx6r8la e3b81npk oa9ii99z fb82vjfj"><span data-icon="forward-chat" class="r83rrh3w"><svg viewBox="0 0 25 25" height="25" width="25" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 25 25"><title>forward-chat</title><path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor" d="M14.248,6.973c0-0.614,0.741-0.921,1.174-0.488l5.131,5.136 c0.269,0.269,0.269,0.704,0,0.973l-5.131,5.136c-0.433,0.433-1.174,0.126-1.174-0.488v-2.319c-4.326,0-7.495,1.235-9.85,3.914 c-0.209,0.237-0.596,0.036-0.511-0.268c1.215-4.391,4.181-8.492,10.361-9.376V6.973z"></path></svg></span></div></div></div></div><div class="p357zi0d g0rxnol2 blj1rie1 px10qoeu ltyqj8pj b4u6kxhc rwlvdxyg"></div></div></div></div>';
          			}
          			else if(obj.mess_type == "location")
                    {
                        _html_data += '<div class="" role="row"><div tabindex="-1" class="CzM4m _2zFLj" data-id="'+obj.wamid+'"><div class="_3EyT- message-out focusable-list-item _1AOLJ _2UtSC _1jHIY"><span class=""></span><div class="UzMP7 _1wK4d"><div class="_1BOF7 _2AOIt"><span aria-label="You:"></span><div><div class="g0rxnol2 k9zdc5o0 ocd2b0bc folpon7g aa0kojfi snweb893 copyable-text" data-pre-plain-text="'+obj.profile_name+'"><div style="height: 150px;" class="g0rxnol2 p357zi0d gndfcl4n ac2vgrno gfz4du6o r7fjleex l8fojup5 paxyh2gw sfeitywo cqsf3vkf _11JPr selectable-text copyable-text" data-plain-text="https://maps.google.com/maps/search/'+obj.loc_name+'/@'+obj.loc_lat+','+obj.loc_long+',17z?hl=en"><a rel="noopener noreferrer" class="r8dz3 edeob0r2" href="https://maps.google.com/maps/search/'+obj.loc_name+'/@'+obj.loc_lat+','+obj.loc_long+',17z?hl=en" target="_blank" aria-label="Open map location"><span data-icon="map-placeholder" class="l7jjieqr fewfhwl7"><svg viewBox="0 0 580 320" height="320" width="580" preserveAspectRatio="xMidYMid meet" class="" version="1.1"><title>ic_tempmap</title><desc>Created with Sketch.</desc><defs></defs><g id="ic_tempmap" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect id="Rectangle-6" fill="#EAEAEA" x="0" y="112" width="358" height="208"></rect><path d="M12.5,541 C-148.598871,541 -281,449.869854 -281,334 C-281,218.130146 -148.598871,127 12.5,127 C173.598871,127 306,218.130146 306,334 C306,449.869854 173.598871,541 12.5,541 Z M12.5,509 C157.919165,509 274,429.102921 274,334 C274,238.897079 157.919165,159 12.5,159 C-132.919165,159 -249,238.897079 -249,334 C-249,429.102921 -132.919165,509 12.5,509 Z" id="Oval-3" fill="#FFF1B6" fill-rule="nonzero"></path><polygon id="Rectangle-6" fill="#CBE6A3" points="6.37225587e-14 0 358 0 358 80 6.37225587e-14 80"></polygon><polygon id="Rectangle-6" fill="#8CCEFF" points="390 -2.82320336e-13 580 -2.82320336e-13 580 80 390 80"></polygon><rect id="Rectangle-6" fill="#F0E0C9" x="391" y="112" width="190" height="59"></rect><rect id="Rectangle-6" fill="#F0E0C9" x="391" y="203" width="110" height="117"></rect><rect id="Rectangle-6" fill="#F0E0C9" x="534" y="203" width="46" height="117"></rect><rect id="Rectangle" fill="#FFF1B6" x="0" y="80" width="580" height="32"></rect><rect id="Rectangle" fill="#FFF1B6" x="391" y="171" width="190" height="32"></rect><rect id="Rectangle" fill="#FFF1B6" x="358" y="0" width="33" height="320"></rect><rect id="Rectangle" fill="#FFF1B6" x="501" y="171" width="33" height="149"></rect></g></svg></span></a></div><div class="cm280p3y k9zdc5o0 ljrqcn24 esbfogcw jfqm35v0 ckm995li mhcwslh8"><div class="_21Ahp"><a dir="auto" href="'+obj.loc_url+'" target="_blank" title="'+obj.loc_name+'" class="f804f6gw gfz4du6o r7fjleex f8jlpxt4 m1e7cby3 lhj4utae le5p0ye3 _11JPr selectable-text copyable-text" data-plain-text="'+obj.loc_name+' '+obj.loc_url+'">'+obj.loc_name+'</a><div title="'+obj.loc_add+'" class="dsh4tgtl _11JPr selectable-text copyable-text">'+obj.loc_add+'</div><span class=""><span class="o38k74y6 i86elurf neme6l2y kojwoqec bbl9m3t3 i5tg98hk jfqm35v0 przvwfww bdbt56hn cr2cog7z" aria-hidden="true"><span class="tvf2evcx oq44ahr5 qg8w82as"></span><span class="tvf2evcx oq44ahr5">'+noSeconds+'</span></span></span></div></div><div class="lhggkp7q fz4q5utg lrw9n60e b9fczbqn"><div class="gq1t1y46 o38k74y6 e4p1bexh cr2cog7z le5p0ye3 p357zi0d gndfcl4n" role="button"><span class="l7jjieqr fewfhwl7" dir="auto">'+noSeconds+'</span><div class="do8e0lj9 l7jjieqr k6y3xtnu">'+_svg_icon+'</div></div></div></div></div><span class=""></span><div class="_1OdBf"></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd p357zi0d dnb887gk gjuq5ydh i2cterl7 kcgo1i74 sap93d0t gndfcl4n FxqSn"><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div></div></div><div class="tvf2evcx m0h2a7mj lb5m6g5c j7l1k36l ktfrpxia nu7pwgvd dnb887gk gjuq5ydh i2cterl7 rqm6ogl5 i5tg98hk folpon7g przvwfww snweb893"><div role="button" tabindex="0" aria-label="Forward media" class="_1Gsa4 p357zi0d gndfcl4n ac2vgrno cxkis295 rqm6ogl5 i5tg98hk f9ovudaz przvwfww gx1rr48f f8jlpxt4 hnx8ox4h k17s6i4e ofejerhi ilbp7ui4 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb a27i2aag rtx6r8la e3b81npk oa9ii99z fb82vjfj"><span data-icon="forward-chat" class="r83rrh3w"><svg viewBox="0 0 25 25" height="25" width="25" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 25 25"><title>forward-chat</title><path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor" d="M14.248,6.973c0-0.614,0.741-0.921,1.174-0.488l5.131,5.136 c0.269,0.269,0.269,0.704,0,0.973l-5.131,5.136c-0.433,0.433-1.174,0.126-1.174-0.488v-2.319c-4.326,0-7.495,1.235-9.85,3.914 c-0.209,0.237-0.596,0.036-0.511-0.268c1.215-4.391,4.181-8.492,10.361-9.376V6.973z"></path></svg></span></div></div></div></div><div class="p357zi0d g0rxnol2 blj1rie1 px10qoeu ltyqj8pj b4u6kxhc rwlvdxyg"></div></div></div></div>';
                    }
          		}
          		_new_d = _old_d;
    		});

    		_html_data+= '</div>';
    		
    		
      		if(_pro_name != ""){
      		    $("#head-img-title").text(_pro_name);
	      	    $("#head-title").text(_pro_name);
	      	    $("#txt_profile_name").val(_pro_name);
      		}
      		else
      		{
      		    $("#head-img-title").text(name);
	      	    $("#head-title").text(name);
	      	    $("#txt_profile_name").val(name);
      		}
    		
          	_p_num = wa_number;
    
	      	$("#real-time-chat").html(_html_data);

    		if(!$("#blank_page").hasClass("hide"))$("#blank_page").addClass('hide');
    		$("#main").removeClass('hide');
    		$('#real-time-chat').animate({scrollTop: $('#real-time-chat').prop('scrollHeight')});
	      }
	      else
	      {
	      	alert('Chat not Found.');
	      }
	});
	}
}
var fulldays = ["SUNDAY", "MONDAY", "TUESDAY", "WENDESDAY", "THURSDAY", "FRIDAY", "SATURDAY"];
// var months   = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];


function formatDate(someDateTimeStamp) {
    var dt = new Date(someDateTimeStamp),
        date = dt.getDate(),
        // month = months[dt.getMonth()],
        timeDiff = someDateTimeStamp - Date.now(),
        diffDays = new Date().getDate() - date,
        diffMonths = new Date().getMonth() - dt.getMonth(),
        diffYears = new Date().getFullYear() - dt.getFullYear();

    if(diffYears === 0 && diffDays === 0 && diffMonths === 0){
      return "TODAY";
    }
    else if(diffYears === 0 && diffDays === 1) {
      return "YESTERDAY";
    }
    else if(diffYears === 0 && diffDays === -1) {
      return "Tomorrow";
    }
    else if(diffYears === 0 && (diffDays > 1 && diffDays < 7)) {
      return fulldays[dt.getDay()];
    }
    else if(diffYears >= 1){
	  return date + "/" + new Date(someDateTimeStamp).getMonth()+1 + "/" + new Date(someDateTimeStamp).getFullYear();
	}
	else {
	    return date + "/" + new Date(someDateTimeStamp).getMonth()+1 + "/" + new Date(someDateTimeStamp).getFullYear();
	  }
}

function show_buttons()
{
	var _len = $("#inner_text_box").text().trim().length;
	var _s_len = $("#inner_text_box").text().length;

	if(_len > 0)
	{
		$("#textbox_title").addClass('hide');
		$("#voice_mess_btn").addClass('hide');
		$("#send_mess_btn").removeClass('hide');
	}
	else
	{
	    if(_s_len > 0)
	    {
	        $("#textbox_title").addClass('hide');
	    }
	    else
	    {
		    $("#textbox_title").removeClass('hide');
		    $("#voice_mess_btn").removeClass('hide');
		    $("#send_mess_btn").addClass('hide');
	    }
	}
}

function show_quick_buttons()
{
    if($("#add_mcross").hasClass("_2Qn52") && $("#add_cross").hasClass("b4a78re4"))
    {
        $("#add_mcross").removeClass('_2Qn52');
        $("#add_cross").removeClass('b4a78re4');
        $("#send_quick_links").addClass('hide');
    }
    else
    {
        $("#add_mcross").addClass('_2Qn52');
        $("#add_cross").addClass('b4a78re4');
        $("#send_quick_links").removeClass('hide');
    }
}

function show_profile(val)
{
    if(val == 1)
    {
        $("#profile_content").removeClass('hide');
    }
    else
    {
        $("#profile_content").addClass('hide');
    }
}

function open_image_file(filename,profile_name,width,height,mtype)
{
    var _add_image = '';
    
    var t_w = 1260; var t_h = 600;
	// custom div logic
	var v_fact = t_h/width; 
	var h_fact = t_w/height;
	var im_fact = Math.min(v_fact, h_fact);
	var new_height = height * im_fact;
	var new_width = width * im_fact;
	
	if(mtype == "O")
	{
	    profile_name = 'You';
	}
    
    
    _add_image = '<div class="lhggkp7q qq0sjtgm ebjesfe0 jxacihee tkdu00h0" tabindex="-1"><div><div tabindex="-1" class=""><div class="overlay _3hM62" data-animate-media-viewer="true"><div class="_2gZs6"><div class="_3hEWf"><div class="_199zF KStWd _2qktw"><div class="_1AHcd"><div class="_13jwn"><div class="g0rxnol2 g9p5wyxn i0tg5vk9 aoogvgrq o2zu3hjb" style="height: 40px; width: 40px;"><span data-icon="default-user" class=""><svg viewBox="0 0 212 212" height="212" width="212" preserveAspectRatio="xMidYMid meet" class="ln8gz9je ppled2lx" version="1.1" x="0px" y="0px" enable-background="new 0 0 212 212"><title>default-user</title><path fill="#DFE5E7" class="background" d="M106.251,0.5C164.653,0.5,212,47.846,212,106.25S164.653,212,106.25,212C47.846,212,0.5,164.654,0.5,106.25 S47.846,0.5,106.251,0.5z"></path><g><path fill="#FFFFFF" class="primary" d="M173.561,171.615c-0.601-0.915-1.287-1.907-2.065-2.955c-0.777-1.049-1.645-2.155-2.608-3.299 c-0.964-1.144-2.024-2.326-3.184-3.527c-1.741-1.802-3.71-3.646-5.924-5.47c-2.952-2.431-6.339-4.824-10.204-7.026 c-1.877-1.07-3.873-2.092-5.98-3.055c-0.062-0.028-0.118-0.059-0.18-0.087c-9.792-4.44-22.106-7.529-37.416-7.529 s-27.624,3.089-37.416,7.529c-0.338,0.153-0.653,0.318-0.985,0.474c-1.431,0.674-2.806,1.376-4.128,2.101 c-0.716,0.393-1.417,0.792-2.101,1.197c-3.421,2.027-6.475,4.191-9.15,6.395c-2.213,1.823-4.182,3.668-5.924,5.47 c-1.161,1.201-2.22,2.384-3.184,3.527c-0.964,1.144-1.832,2.25-2.609,3.299c-0.778,1.049-1.464,2.04-2.065,2.955 c-0.557,0.848-1.033,1.622-1.447,2.324c-0.033,0.056-0.073,0.119-0.104,0.174c-0.435,0.744-0.79,1.392-1.07,1.926 c-0.559,1.068-0.818,1.678-0.818,1.678v0.398c18.285,17.927,43.322,28.985,70.945,28.985c27.678,0,52.761-11.103,71.055-29.095 v-0.289c0,0-0.619-1.45-1.992-3.778C174.594,173.238,174.117,172.463,173.561,171.615z"></path><path fill="#FFFFFF" class="primary" d="M106.002,125.5c2.645,0,5.212-0.253,7.68-0.737c1.234-0.242,2.443-0.542,3.624-0.896 c1.772-0.532,3.482-1.188,5.12-1.958c2.184-1.027,4.242-2.258,6.15-3.67c2.863-2.119,5.39-4.646,7.509-7.509 c0.706-0.954,1.367-1.945,1.98-2.971c0.919-1.539,1.729-3.155,2.422-4.84c0.462-1.123,0.872-2.277,1.226-3.458 c0.177-0.591,0.341-1.188,0.49-1.792c0.299-1.208,0.542-2.443,0.725-3.701c0.275-1.887,0.417-3.827,0.417-5.811 c0-1.984-0.142-3.925-0.417-5.811c-0.184-1.258-0.426-2.493-0.725-3.701c-0.15-0.604-0.313-1.202-0.49-1.793 c-0.354-1.181-0.764-2.335-1.226-3.458c-0.693-1.685-1.504-3.301-2.422-4.84c-0.613-1.026-1.274-2.017-1.98-2.971 c-2.119-2.863-4.646-5.39-7.509-7.509c-1.909-1.412-3.966-2.643-6.15-3.67c-1.638-0.77-3.348-1.426-5.12-1.958 c-1.181-0.355-2.39-0.655-3.624-0.896c-2.468-0.484-5.035-0.737-7.68-0.737c-21.162,0-37.345,16.183-37.345,37.345 C68.657,109.317,84.84,125.5,106.002,125.5z"></path></g></svg></span></div></div></div><div class="_8nE1Y"><div role="gridcell" aria-colindex="2" class="y_sn4"><div class="_21S-L"><span dir="auto" aria-label="" style="min-height: 0px;" class="ggj6brxn gfz4du6o r7fjleex g0rxnol2 lhj4utae le5p0ye3 _11JPr">'+profile_name+'</span></div></div></div></div></div><div class="_2eIcs"><div class="_3qNGb _2XdMx"><div class="_3OtEr" onclick="javascript:download_image_file(\''+filename+'\');"><div aria-disabled="false" role="button" tabindex="0" class="_3ndVb fbgy3m38 ft2m32mm oq31bsqd nu34rnf1" title="Download" aria-label="Download"><span data-icon="download" class=""><svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24"><title>download</title><path fill="currentColor" d="M18.9,10.3h-4V4.4H9v5.9H5l6.9,6.9L18.9,10.3z M5.1,19.2v2H19v-2H5.1z"></path></svg></span></div><span class=""></span></div><div class="_3OtEr" onclick="javascript:close_image_file();"><div aria-disabled="false" role="button" tabindex="0" class="_3ndVb fbgy3m38 ft2m32mm oq31bsqd nu34rnf1" title="Close" aria-label="Close"><span data-icon="x-viewer" class=""><svg viewBox="0 0 24 24" height="24" width="24" preserveAspectRatio="xMidYMid meet" class="" version="1.1" x="0px" y="0px" enable-background="new 0 0 24 24"><title>x-viewer</title><path fill="currentColor" d="M19.8,5.8l-1.6-1.6L12,10.4L5.8,4.2L4.2,5.8l6.2,6.2l-6.2,6.2l1.6,1.6l6.2-6.2l6.2,6.2l1.6-1.6L13.6,12 L19.8,5.8z"></path></svg></span></div><span class=""></span></div></div></div></div><div class="_1OVaT"><div class="_1I-Pt"><div class="_2pktu _2MmTH _2zWAV _3VqhE"><div style="position: relative; width: '+new_width+'px; height: '+new_height+'px; transition: transform 300ms cubic-bezier(0.1, 0.82, 0.25, 1) 0s;"><div role="img" class="gndfcl4n p357zi0d ppled2lx ac2vgrno gfz4du6o r7fjleex g0rxnol2 ln8gz9je b9fczbqn bn05jr7j"><div class="g0rxnol2 ln8gz9je ppled2lx"><div class="lhggkp7q jnl3jror p357zi0d gndfcl4n ac2vgrno ln8gz9je ppled2lx"><div class="_2pktu _2MmTH _3VqhE"><div style="position: relative; width: 667px; height: 458.982px;"><div class="_1oyAw"><img class="_6-lnD" src="'+_img_path+filename+'" alt=""></div></div></div></div><div class="lhggkp7q jnl3jror p357zi0d gndfcl4n ac2vgrno ln8gz9je ppled2lx"><div><img crossorigin="anonymous" src="'+_img_path+filename+'" alt="" draggable="true" class="gndfcl4n p357zi0d ppled2lx ac2vgrno gfz4du6o r7fjleex g0rxnol2 ln8gz9je b9fczbqn _11JPr" tabindex="0" style="visibility: visible;"></div></div></div></div><div class="p357zi0d lhggkp7q cogk65jn px10qoeu ltyqj8pj rpx5kzhc ex3gcxaf mkwewc5k"></div></div></div></div></div></div></div></div></div>';
    
    $("#media_open_form").html(_add_image);
}

function close_image_file()
{
    $("#media_open_form").html('');
}

function download_image_file(filename)
{
    var link = document.createElement('a');
    link.href = _img_path+filename;
    link.download = filename;
    link.click();
    link.remove();
}

function download_doc_file(filename)
{
    var link = document.createElement('a');
    link.href = _docs_path+filename;
    link.download = filename;
    link.click();
    link.remove();
}

function download_video_file(filename)
{
    var link = document.createElement('a');
    link.href = _video_path+filename;
    link.download = filename;
    link.click();
    link.remove();
}

function download_audio_file(filename)
{
    var link = document.createElement('a');
    link.href = _audio_path+filename;
    link.download = filename;
    link.click();
    link.remove();
}

function search_contacts()
{
    var _len = $("#search_text_box").text().trim().length;
    if(_len > 0)
    {
        var _search_text = $("#search_text_box").text().trim();
        load_all_chat_contacts(_search_text);
    }
}

function send_message()
{
	var data = {};

	//need to get the content variables
	var _text_content = $("#inner_text_box").text();
	var _profile_name = $("#txt_profile_name").val();
	var _ph_number    = $("#txt_phone_numer").val();

	data.text_message = _text_content;
	data.profile_name = _profile_name;
	data.ph_number    = _ph_number;

	$.post(admin_url + 'whatsapp/send_text_message/', data).done(function(response) {
	      response = JSON.parse(response);
	      if (response.success) {
	      	$("#inner_text_box").text('');
	      	$("#textbox_title").removeClass('hide');
			$("#voice_mess_btn").removeClass('hide');
			$("#send_mess_btn").addClass('hide');
            
            load_all_chat_contacts();
	      	load_contact_chats(_ph_number,_profile_name);
	      }
	      else
	      {
	      	$("#inner_text_box").text('');
	      	$("#textbox_title").removeClass('hide');
			$("#voice_mess_btn").removeClass('hide');
			$("#send_mess_btn").addClass('hide');
	      }
	  });

}

