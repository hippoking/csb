DROP TABLE cb_aggregator_content_bc;<|||||||>

CREATE TABLE `cb_aggregator_content_bc` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) DEFAULT NULL,
  `model_orientation` varchar(255) DEFAULT NULL,
  `model_room_url` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `model_is_online` varchar(255) NOT NULL DEFAULT '0',
  `model_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_name` varchar(255) DEFAULT NULL,
  `model_bio_age` varchar(255) DEFAULT NULL,
  `model_bio_gender` varchar(255) DEFAULT NULL,
  `model_bio_preference` varchar(255) DEFAULT NULL,
  `model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_zodiac` varchar(255) DEFAULT NULL,
  `model_bio_height` varchar(255) DEFAULT NULL,
  `model_bio_weight` varchar(255) DEFAULT NULL,
  `model_bio_hair` varchar(255) DEFAULT NULL,
  `model_bio_eye` varchar(255) DEFAULT NULL,
  `model_bio_build` varchar(255) DEFAULT NULL,
  `model_bio_ethnicity` varchar(255) DEFAULT NULL,
  `model_bio_cup` varchar(255) DEFAULT NULL,
  `model_bio_pubic` varchar(255) DEFAULT NULL,
  `model_bio_measurements` varchar(255) DEFAULT NULL,
  `model_bio_attributes` varchar(255) DEFAULT NULL,
  `model_bio_body_hair` varchar(255) DEFAULT NULL,
  `model_bio_circumcised` varchar(255) DEFAULT NULL,
  `model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_display_name` varchar(255) DEFAULT NULL,
  `model_bio_spoken_languages` varchar(255) DEFAULT NULL,
  `model_bio_birthday` varchar(255) DEFAULT NULL,
  `model_bio_current_show` varchar(255) DEFAULT NULL,
  `model_bio_is_new` varchar(255) DEFAULT NULL,
  `model_bio_num_followers` varchar(255) DEFAULT NULL,
  `model_bio_is_hd` varchar(255) DEFAULT NULL,
  `model_bio_content` varchar(765) DEFAULT NULL,
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed_revshare` varchar(255) DEFAULT NULL,
  `model_bio_tags` varchar(255) DEFAULT NULL,
  `model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_appearances` varchar(765) DEFAULT NULL,
  `model_bio_banned_countries` varchar(765) DEFAULT NULL,
  `model_was_used` varchar(255) NOT NULL DEFAULT '0',
  `model_with_blog` varchar(255) NOT NULL DEFAULT '0',
  `gone_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `spinned_url` varchar(255) DEFAULT NULL,
  `spinned_title` varchar(255) DEFAULT NULL,
  `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gallery_click_text` varchar(255) DEFAULT NULL,
  `was_spinned` varchar(255) NOT NULL DEFAULT '0',
  `cannot_spin` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_id` varchar(255) DEFAULT NULL,
  `model_bio_stars` varchar(255) DEFAULT NULL,
  `model_bio_props` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_aggregator_content_cabs;<|||||||>

CREATE TABLE `cb_aggregator_content_cabs` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) DEFAULT NULL,
  `model_orientation` varchar(255) DEFAULT NULL,
  `model_room_url` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `model_is_online` varchar(255) NOT NULL DEFAULT '0',
  `model_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_name` varchar(255) DEFAULT NULL,
  `model_bio_age` varchar(255) DEFAULT NULL,
  `model_bio_gender` varchar(255) DEFAULT NULL,
  `model_bio_preference` varchar(255) DEFAULT NULL,
  `model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_zodiac` varchar(255) DEFAULT NULL,
  `model_bio_height` varchar(255) DEFAULT NULL,
  `model_bio_weight` varchar(255) DEFAULT NULL,
  `model_bio_hair` varchar(255) DEFAULT NULL,
  `model_bio_eye` varchar(255) DEFAULT NULL,
  `model_bio_build` varchar(255) DEFAULT NULL,
  `model_bio_ethnicity` varchar(255) DEFAULT NULL,
  `model_bio_cup` varchar(255) DEFAULT NULL,
  `model_bio_pubic` varchar(255) DEFAULT NULL,
  `model_bio_measurements` varchar(255) DEFAULT NULL,
  `model_bio_attributes` varchar(255) DEFAULT NULL,
  `model_bio_body_hair` varchar(255) DEFAULT NULL,
  `model_bio_circumcised` varchar(255) DEFAULT NULL,
  `model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_display_name` varchar(255) DEFAULT NULL,
  `model_bio_spoken_languages` varchar(255) DEFAULT NULL,
  `model_bio_birthday` varchar(255) DEFAULT NULL,
  `model_bio_current_show` varchar(255) DEFAULT NULL,
  `model_bio_is_new` varchar(255) DEFAULT NULL,
  `model_bio_num_followers` varchar(255) DEFAULT NULL,
  `model_bio_is_hd` varchar(255) DEFAULT NULL,
  `model_bio_content` varchar(765) DEFAULT NULL,
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed_revshare` varchar(255) DEFAULT NULL,
  `model_bio_tags` varchar(255) DEFAULT NULL,
  `model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_appearances` varchar(765) DEFAULT NULL,
  `model_bio_banned_countries` varchar(765) DEFAULT NULL,
  `model_was_used` varchar(255) NOT NULL DEFAULT '0',
  `model_with_blog` varchar(255) NOT NULL DEFAULT '0',
  `gone_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `spinned_url` varchar(255) DEFAULT NULL,
  `spinned_title` varchar(255) DEFAULT NULL,
  `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gallery_click_text` varchar(255) DEFAULT NULL,
  `was_spinned` varchar(255) NOT NULL DEFAULT '0',
  `cannot_spin` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_id` varchar(255) DEFAULT NULL,
  `model_bio_stars` varchar(255) DEFAULT NULL,
  `model_bio_props` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_aggregator_content_cb;<|||||||>

CREATE TABLE `cb_aggregator_content_cb` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) DEFAULT NULL,
  `model_orientation` varchar(255) DEFAULT NULL,
  `model_room_url` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `model_is_online` varchar(255) NOT NULL DEFAULT '0',
  `model_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_name` varchar(255) DEFAULT NULL,
  `model_bio_age` varchar(255) DEFAULT NULL,
  `model_bio_gender` varchar(255) DEFAULT NULL,
  `model_bio_preference` varchar(255) DEFAULT NULL,
  `model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_zodiac` varchar(255) DEFAULT NULL,
  `model_bio_height` varchar(255) DEFAULT NULL,
  `model_bio_weight` varchar(255) DEFAULT NULL,
  `model_bio_hair` varchar(255) DEFAULT NULL,
  `model_bio_eye` varchar(255) DEFAULT NULL,
  `model_bio_build` varchar(255) DEFAULT NULL,
  `model_bio_ethnicity` varchar(255) DEFAULT NULL,
  `model_bio_cup` varchar(255) DEFAULT NULL,
  `model_bio_pubic` varchar(255) DEFAULT NULL,
  `model_bio_measurements` varchar(255) DEFAULT NULL,
  `model_bio_attributes` varchar(255) DEFAULT NULL,
  `model_bio_body_hair` varchar(255) DEFAULT NULL,
  `model_bio_circumcised` varchar(255) DEFAULT NULL,
  `model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_display_name` varchar(255) DEFAULT NULL,
  `model_bio_spoken_languages` varchar(255) DEFAULT NULL,
  `model_bio_birthday` varchar(255) DEFAULT NULL,
  `model_bio_current_show` varchar(255) DEFAULT NULL,
  `model_bio_is_new` varchar(255) DEFAULT NULL,
  `model_bio_num_followers` varchar(255) DEFAULT NULL,
  `model_bio_is_hd` varchar(255) DEFAULT NULL,
  `model_bio_content` varchar(765) DEFAULT NULL,
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed_revshare` varchar(255) DEFAULT NULL,
  `model_bio_tags` varchar(255) DEFAULT NULL,
  `model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_appearances` varchar(765) DEFAULT NULL,
  `model_bio_banned_countries` varchar(765) DEFAULT NULL,
  `model_was_used` varchar(255) NOT NULL DEFAULT '0',
  `model_with_blog` varchar(255) NOT NULL DEFAULT '0',
  `gone_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `spinned_url` varchar(255) DEFAULT NULL,
  `spinned_title` varchar(255) DEFAULT NULL,
  `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gallery_click_text` varchar(255) DEFAULT NULL,
  `was_spinned` varchar(255) NOT NULL DEFAULT '0',
  `cannot_spin` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_id` varchar(255) DEFAULT NULL,
  `model_bio_stars` varchar(255) DEFAULT NULL,
  `model_bio_props` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_aggregator_content_cg;<|||||||>

CREATE TABLE `cb_aggregator_content_cg` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) DEFAULT NULL,
  `model_orientation` varchar(255) DEFAULT NULL,
  `model_room_url` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `model_is_online` varchar(255) NOT NULL DEFAULT '0',
  `model_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_name` varchar(255) DEFAULT NULL,
  `model_bio_age` varchar(255) DEFAULT NULL,
  `model_bio_gender` varchar(255) DEFAULT NULL,
  `model_bio_preference` varchar(255) DEFAULT NULL,
  `model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_zodiac` varchar(255) DEFAULT NULL,
  `model_bio_height` varchar(255) DEFAULT NULL,
  `model_bio_weight` varchar(255) DEFAULT NULL,
  `model_bio_hair` varchar(255) DEFAULT NULL,
  `model_bio_eye` varchar(255) DEFAULT NULL,
  `model_bio_build` varchar(255) DEFAULT NULL,
  `model_bio_ethnicity` varchar(255) DEFAULT NULL,
  `model_bio_cup` varchar(255) DEFAULT NULL,
  `model_bio_pubic` varchar(255) DEFAULT NULL,
  `model_bio_measurements` varchar(255) DEFAULT NULL,
  `model_bio_attributes` varchar(255) DEFAULT NULL,
  `model_bio_body_hair` varchar(255) DEFAULT NULL,
  `model_bio_circumcised` varchar(255) DEFAULT NULL,
  `model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_display_name` varchar(255) DEFAULT NULL,
  `model_bio_spoken_languages` varchar(255) DEFAULT NULL,
  `model_bio_birthday` varchar(255) DEFAULT NULL,
  `model_bio_current_show` varchar(255) DEFAULT NULL,
  `model_bio_is_new` varchar(255) DEFAULT NULL,
  `model_bio_num_followers` varchar(255) DEFAULT NULL,
  `model_bio_is_hd` varchar(255) DEFAULT NULL,
  `model_bio_content` varchar(765) DEFAULT NULL,
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed_revshare` varchar(255) DEFAULT NULL,
  `model_bio_tags` varchar(255) DEFAULT NULL,
  `model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_appearances` varchar(765) DEFAULT NULL,
  `model_bio_banned_countries` varchar(765) DEFAULT NULL,
  `model_was_used` varchar(255) NOT NULL DEFAULT '0',
  `model_with_blog` varchar(255) NOT NULL DEFAULT '0',
  `gone_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `spinned_url` varchar(255) DEFAULT NULL,
  `spinned_title` varchar(255) DEFAULT NULL,
  `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gallery_click_text` varchar(255) DEFAULT NULL,
  `was_spinned` varchar(255) NOT NULL DEFAULT '0',
  `cannot_spin` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_id` varchar(255) DEFAULT NULL,
  `model_bio_stars` varchar(255) DEFAULT NULL,
  `model_bio_props` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_aggregator_content_il;<|||||||>

CREATE TABLE `cb_aggregator_content_il` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) DEFAULT NULL,
  `model_orientation` varchar(255) DEFAULT NULL,
  `model_room_url` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `model_is_online` varchar(255) NOT NULL DEFAULT '0',
  `model_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_name` varchar(255) DEFAULT NULL,
  `model_bio_age` varchar(255) DEFAULT NULL,
  `model_bio_gender` varchar(255) DEFAULT NULL,
  `model_bio_preference` varchar(255) DEFAULT NULL,
  `model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_zodiac` varchar(255) DEFAULT NULL,
  `model_bio_height` varchar(255) DEFAULT NULL,
  `model_bio_weight` varchar(255) DEFAULT NULL,
  `model_bio_hair` varchar(255) DEFAULT NULL,
  `model_bio_eye` varchar(255) DEFAULT NULL,
  `model_bio_build` varchar(255) DEFAULT NULL,
  `model_bio_ethnicity` varchar(255) DEFAULT NULL,
  `model_bio_cup` varchar(255) DEFAULT NULL,
  `model_bio_pubic` varchar(255) DEFAULT NULL,
  `model_bio_measurements` varchar(255) DEFAULT NULL,
  `model_bio_attributes` varchar(255) DEFAULT NULL,
  `model_bio_body_hair` varchar(255) DEFAULT NULL,
  `model_bio_circumcised` varchar(255) DEFAULT NULL,
  `model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_display_name` varchar(255) DEFAULT NULL,
  `model_bio_spoken_languages` varchar(255) DEFAULT NULL,
  `model_bio_birthday` varchar(255) DEFAULT NULL,
  `model_bio_current_show` varchar(255) DEFAULT NULL,
  `model_bio_is_new` varchar(255) DEFAULT NULL,
  `model_bio_num_followers` varchar(255) DEFAULT NULL,
  `model_bio_is_hd` varchar(255) DEFAULT NULL,
  `model_bio_content` varchar(765) DEFAULT NULL,
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed_revshare` varchar(255) DEFAULT NULL,
  `model_bio_tags` varchar(255) DEFAULT NULL,
  `model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_appearances` varchar(765) DEFAULT NULL,
  `model_bio_banned_countries` varchar(765) DEFAULT NULL,
  `model_was_used` varchar(255) NOT NULL DEFAULT '0',
  `model_with_blog` varchar(255) NOT NULL DEFAULT '0',
  `gone_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `spinned_url` varchar(255) DEFAULT NULL,
  `spinned_title` varchar(255) DEFAULT NULL,
  `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gallery_click_text` varchar(255) DEFAULT NULL,
  `was_spinned` varchar(255) NOT NULL DEFAULT '0',
  `cannot_spin` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_id` varchar(255) DEFAULT NULL,
  `model_bio_stars` varchar(255) DEFAULT NULL,
  `model_bio_props` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_aggregator_content_lj;<|||||||>

CREATE TABLE `cb_aggregator_content_lj` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) DEFAULT NULL,
  `model_orientation` varchar(255) DEFAULT NULL,
  `model_room_url` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `model_is_online` varchar(255) NOT NULL DEFAULT '0',
  `model_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_name` varchar(255) DEFAULT NULL,
  `model_bio_age` varchar(255) DEFAULT NULL,
  `model_bio_gender` varchar(255) DEFAULT NULL,
  `model_bio_preference` varchar(255) DEFAULT NULL,
  `model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_zodiac` varchar(255) DEFAULT NULL,
  `model_bio_height` varchar(255) DEFAULT NULL,
  `model_bio_weight` varchar(255) DEFAULT NULL,
  `model_bio_hair` varchar(255) DEFAULT NULL,
  `model_bio_eye` varchar(255) DEFAULT NULL,
  `model_bio_build` varchar(255) DEFAULT NULL,
  `model_bio_ethnicity` varchar(255) DEFAULT NULL,
  `model_bio_cup` varchar(255) DEFAULT NULL,
  `model_bio_pubic` varchar(255) DEFAULT NULL,
  `model_bio_measurements` varchar(255) DEFAULT NULL,
  `model_bio_attributes` varchar(255) DEFAULT NULL,
  `model_bio_body_hair` varchar(255) DEFAULT NULL,
  `model_bio_circumcised` varchar(255) DEFAULT NULL,
  `model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_display_name` varchar(255) DEFAULT NULL,
  `model_bio_spoken_languages` varchar(255) DEFAULT NULL,
  `model_bio_birthday` varchar(255) DEFAULT NULL,
  `model_bio_current_show` varchar(255) DEFAULT NULL,
  `model_bio_is_new` varchar(255) DEFAULT NULL,
  `model_bio_num_followers` varchar(255) DEFAULT NULL,
  `model_bio_is_hd` varchar(255) DEFAULT NULL,
  `model_bio_content` varchar(765) DEFAULT NULL,
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed_revshare` varchar(255) DEFAULT NULL,
  `model_bio_tags` varchar(255) DEFAULT NULL,
  `model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_appearances` varchar(765) DEFAULT NULL,
  `model_bio_banned_countries` varchar(765) DEFAULT NULL,
  `model_was_used` varchar(255) NOT NULL DEFAULT '0',
  `model_with_blog` varchar(255) NOT NULL DEFAULT '0',
  `gone_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `spinned_url` varchar(255) DEFAULT NULL,
  `spinned_title` varchar(255) DEFAULT NULL,
  `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gallery_click_text` varchar(255) DEFAULT NULL,
  `was_spinned` varchar(255) NOT NULL DEFAULT '0',
  `cannot_spin` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_id` varchar(255) DEFAULT NULL,
  `model_bio_stars` varchar(255) DEFAULT NULL,
  `model_bio_props` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_aggregator_content_lvsa;<|||||||>

CREATE TABLE `cb_aggregator_content_lvsa` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) DEFAULT NULL,
  `model_orientation` varchar(255) DEFAULT NULL,
  `model_room_url` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `model_is_online` varchar(255) NOT NULL DEFAULT '0',
  `model_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_name` varchar(255) DEFAULT NULL,
  `model_bio_age` varchar(255) DEFAULT NULL,
  `model_bio_gender` varchar(255) DEFAULT NULL,
  `model_bio_preference` varchar(255) DEFAULT NULL,
  `model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_zodiac` varchar(255) DEFAULT NULL,
  `model_bio_height` varchar(255) DEFAULT NULL,
  `model_bio_weight` varchar(255) DEFAULT NULL,
  `model_bio_hair` varchar(255) DEFAULT NULL,
  `model_bio_eye` varchar(255) DEFAULT NULL,
  `model_bio_build` varchar(255) DEFAULT NULL,
  `model_bio_ethnicity` varchar(255) DEFAULT NULL,
  `model_bio_cup` varchar(255) DEFAULT NULL,
  `model_bio_pubic` varchar(255) DEFAULT NULL,
  `model_bio_measurements` varchar(255) DEFAULT NULL,
  `model_bio_attributes` varchar(255) DEFAULT NULL,
  `model_bio_body_hair` varchar(255) DEFAULT NULL,
  `model_bio_circumcised` varchar(255) DEFAULT NULL,
  `model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_display_name` varchar(255) DEFAULT NULL,
  `model_bio_spoken_languages` varchar(255) DEFAULT NULL,
  `model_bio_birthday` varchar(255) DEFAULT NULL,
  `model_bio_current_show` varchar(255) DEFAULT NULL,
  `model_bio_is_new` varchar(255) DEFAULT NULL,
  `model_bio_num_followers` varchar(255) DEFAULT NULL,
  `model_bio_is_hd` varchar(255) DEFAULT NULL,
  `model_bio_content` varchar(765) DEFAULT NULL,
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed_revshare` varchar(255) DEFAULT NULL,
  `model_bio_tags` varchar(255) DEFAULT NULL,
  `model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_appearances` varchar(765) DEFAULT NULL,
  `model_bio_banned_countries` varchar(765) DEFAULT NULL,
  `model_was_used` varchar(255) NOT NULL DEFAULT '0',
  `model_with_blog` varchar(255) NOT NULL DEFAULT '0',
  `gone_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `spinned_url` varchar(255) DEFAULT NULL,
  `spinned_title` varchar(255) DEFAULT NULL,
  `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gallery_click_text` varchar(255) DEFAULT NULL,
  `was_spinned` varchar(255) NOT NULL DEFAULT '0',
  `cannot_spin` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_id` varchar(255) DEFAULT NULL,
  `model_bio_stars` varchar(255) DEFAULT NULL,
  `model_bio_props` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_aggregator_content_matc;<|||||||>

CREATE TABLE `cb_aggregator_content_matc` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) DEFAULT NULL,
  `model_orientation` varchar(255) DEFAULT NULL,
  `model_room_url` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `model_is_online` varchar(255) NOT NULL DEFAULT '0',
  `model_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_name` varchar(255) DEFAULT NULL,
  `model_bio_age` varchar(255) DEFAULT NULL,
  `model_bio_gender` varchar(255) DEFAULT NULL,
  `model_bio_preference` varchar(255) DEFAULT NULL,
  `model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_zodiac` varchar(255) DEFAULT NULL,
  `model_bio_height` varchar(255) DEFAULT NULL,
  `model_bio_weight` varchar(255) DEFAULT NULL,
  `model_bio_hair` varchar(255) DEFAULT NULL,
  `model_bio_eye` varchar(255) DEFAULT NULL,
  `model_bio_build` varchar(255) DEFAULT NULL,
  `model_bio_ethnicity` varchar(255) DEFAULT NULL,
  `model_bio_cup` varchar(255) DEFAULT NULL,
  `model_bio_pubic` varchar(255) DEFAULT NULL,
  `model_bio_measurements` varchar(255) DEFAULT NULL,
  `model_bio_attributes` varchar(255) DEFAULT NULL,
  `model_bio_body_hair` varchar(255) DEFAULT NULL,
  `model_bio_circumcised` varchar(255) DEFAULT NULL,
  `model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_display_name` varchar(255) DEFAULT NULL,
  `model_bio_spoken_languages` varchar(255) DEFAULT NULL,
  `model_bio_birthday` varchar(255) DEFAULT NULL,
  `model_bio_current_show` varchar(255) DEFAULT NULL,
  `model_bio_is_new` varchar(255) DEFAULT NULL,
  `model_bio_num_followers` varchar(255) DEFAULT NULL,
  `model_bio_is_hd` varchar(255) DEFAULT NULL,
  `model_bio_content` varchar(765) DEFAULT NULL,
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed_revshare` varchar(255) DEFAULT NULL,
  `model_bio_tags` varchar(255) DEFAULT NULL,
  `model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_appearances` varchar(765) DEFAULT NULL,
  `model_bio_banned_countries` varchar(765) DEFAULT NULL,
  `model_was_used` varchar(255) NOT NULL DEFAULT '0',
  `model_with_blog` varchar(255) NOT NULL DEFAULT '0',
  `gone_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `spinned_url` varchar(255) DEFAULT NULL,
  `spinned_title` varchar(255) DEFAULT NULL,
  `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gallery_click_text` varchar(255) DEFAULT NULL,
  `was_spinned` varchar(255) NOT NULL DEFAULT '0',
  `cannot_spin` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_id` varchar(255) DEFAULT NULL,
  `model_bio_stars` varchar(255) DEFAULT NULL,
  `model_bio_props` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_aggregator_content_mtrc;<|||||||>

CREATE TABLE `cb_aggregator_content_mtrc` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) DEFAULT NULL,
  `model_orientation` varchar(255) DEFAULT NULL,
  `model_room_url` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `model_is_online` varchar(255) NOT NULL DEFAULT '0',
  `model_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_name` varchar(255) DEFAULT NULL,
  `model_bio_age` varchar(255) DEFAULT NULL,
  `model_bio_gender` varchar(255) DEFAULT NULL,
  `model_bio_preference` varchar(255) DEFAULT NULL,
  `model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_zodiac` varchar(255) DEFAULT NULL,
  `model_bio_height` varchar(255) DEFAULT NULL,
  `model_bio_weight` varchar(255) DEFAULT NULL,
  `model_bio_hair` varchar(255) DEFAULT NULL,
  `model_bio_eye` varchar(255) DEFAULT NULL,
  `model_bio_build` varchar(255) DEFAULT NULL,
  `model_bio_ethnicity` varchar(255) DEFAULT NULL,
  `model_bio_cup` varchar(255) DEFAULT NULL,
  `model_bio_pubic` varchar(255) DEFAULT NULL,
  `model_bio_measurements` varchar(255) DEFAULT NULL,
  `model_bio_attributes` varchar(255) DEFAULT NULL,
  `model_bio_body_hair` varchar(255) DEFAULT NULL,
  `model_bio_circumcised` varchar(255) DEFAULT NULL,
  `model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_display_name` varchar(255) DEFAULT NULL,
  `model_bio_spoken_languages` varchar(255) DEFAULT NULL,
  `model_bio_birthday` varchar(255) DEFAULT NULL,
  `model_bio_current_show` varchar(255) DEFAULT NULL,
  `model_bio_is_new` varchar(255) DEFAULT NULL,
  `model_bio_num_followers` varchar(255) DEFAULT NULL,
  `model_bio_is_hd` varchar(255) DEFAULT NULL,
  `model_bio_content` varchar(765) DEFAULT NULL,
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed_revshare` varchar(255) DEFAULT NULL,
  `model_bio_tags` varchar(255) DEFAULT NULL,
  `model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_appearances` varchar(765) DEFAULT NULL,
  `model_bio_banned_countries` varchar(765) DEFAULT NULL,
  `model_was_used` varchar(255) NOT NULL DEFAULT '0',
  `model_with_blog` varchar(255) NOT NULL DEFAULT '0',
  `gone_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `spinned_url` varchar(255) DEFAULT NULL,
  `spinned_title` varchar(255) DEFAULT NULL,
  `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gallery_click_text` varchar(255) DEFAULT NULL,
  `was_spinned` varchar(255) NOT NULL DEFAULT '0',
  `cannot_spin` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_id` varchar(255) DEFAULT NULL,
  `model_bio_stars` varchar(255) DEFAULT NULL,
  `model_bio_props` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_aggregator_content_sm;<|||||||>

CREATE TABLE `cb_aggregator_content_sm` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) DEFAULT NULL,
  `model_orientation` varchar(255) DEFAULT NULL,
  `model_room_url` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `model_is_online` varchar(255) NOT NULL DEFAULT '0',
  `model_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_name` varchar(255) DEFAULT NULL,
  `model_bio_age` varchar(255) DEFAULT NULL,
  `model_bio_gender` varchar(255) DEFAULT NULL,
  `model_bio_preference` varchar(255) DEFAULT NULL,
  `model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_zodiac` varchar(255) DEFAULT NULL,
  `model_bio_height` varchar(255) DEFAULT NULL,
  `model_bio_weight` varchar(255) DEFAULT NULL,
  `model_bio_hair` varchar(255) DEFAULT NULL,
  `model_bio_eye` varchar(255) DEFAULT NULL,
  `model_bio_build` varchar(255) DEFAULT NULL,
  `model_bio_ethnicity` varchar(255) DEFAULT NULL,
  `model_bio_cup` varchar(255) DEFAULT NULL,
  `model_bio_pubic` varchar(255) DEFAULT NULL,
  `model_bio_measurements` varchar(255) DEFAULT NULL,
  `model_bio_attributes` varchar(255) DEFAULT NULL,
  `model_bio_body_hair` varchar(255) DEFAULT NULL,
  `model_bio_circumcised` varchar(255) DEFAULT NULL,
  `model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_display_name` varchar(255) DEFAULT NULL,
  `model_bio_spoken_languages` varchar(255) DEFAULT NULL,
  `model_bio_birthday` varchar(255) DEFAULT NULL,
  `model_bio_current_show` varchar(255) DEFAULT NULL,
  `model_bio_is_new` varchar(255) DEFAULT NULL,
  `model_bio_num_followers` varchar(255) DEFAULT NULL,
  `model_bio_is_hd` varchar(255) DEFAULT NULL,
  `model_bio_content` varchar(765) DEFAULT NULL,
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed_revshare` varchar(255) DEFAULT NULL,
  `model_bio_tags` varchar(255) DEFAULT NULL,
  `model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_appearances` varchar(765) DEFAULT NULL,
  `model_bio_banned_countries` varchar(765) DEFAULT NULL,
  `model_was_used` varchar(255) NOT NULL DEFAULT '0',
  `model_with_blog` varchar(255) NOT NULL DEFAULT '0',
  `gone_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `spinned_url` varchar(255) DEFAULT NULL,
  `spinned_title` varchar(255) DEFAULT NULL,
  `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gallery_click_text` varchar(255) DEFAULT NULL,
  `was_spinned` varchar(255) NOT NULL DEFAULT '0',
  `cannot_spin` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_id` varchar(255) DEFAULT NULL,
  `model_bio_stars` varchar(255) DEFAULT NULL,
  `model_bio_props` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_aggregator_content_stme;<|||||||>

CREATE TABLE `cb_aggregator_content_stme` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) DEFAULT NULL,
  `model_orientation` varchar(255) DEFAULT NULL,
  `model_room_url` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `model_is_online` varchar(255) NOT NULL DEFAULT '0',
  `model_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_name` varchar(255) DEFAULT NULL,
  `model_bio_age` varchar(255) DEFAULT NULL,
  `model_bio_gender` varchar(255) DEFAULT NULL,
  `model_bio_preference` varchar(255) DEFAULT NULL,
  `model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_zodiac` varchar(255) DEFAULT NULL,
  `model_bio_height` varchar(255) DEFAULT NULL,
  `model_bio_weight` varchar(255) DEFAULT NULL,
  `model_bio_hair` varchar(255) DEFAULT NULL,
  `model_bio_eye` varchar(255) DEFAULT NULL,
  `model_bio_build` varchar(255) DEFAULT NULL,
  `model_bio_ethnicity` varchar(255) DEFAULT NULL,
  `model_bio_cup` varchar(255) DEFAULT NULL,
  `model_bio_pubic` varchar(255) DEFAULT NULL,
  `model_bio_measurements` varchar(255) DEFAULT NULL,
  `model_bio_attributes` varchar(255) DEFAULT NULL,
  `model_bio_body_hair` varchar(255) DEFAULT NULL,
  `model_bio_circumcised` varchar(255) DEFAULT NULL,
  `model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_display_name` varchar(255) DEFAULT NULL,
  `model_bio_spoken_languages` varchar(255) DEFAULT NULL,
  `model_bio_birthday` varchar(255) DEFAULT NULL,
  `model_bio_current_show` varchar(255) DEFAULT NULL,
  `model_bio_is_new` varchar(255) DEFAULT NULL,
  `model_bio_num_followers` varchar(255) DEFAULT NULL,
  `model_bio_is_hd` varchar(255) DEFAULT NULL,
  `model_bio_content` varchar(765) DEFAULT NULL,
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed_revshare` varchar(255) DEFAULT NULL,
  `model_bio_tags` varchar(255) DEFAULT NULL,
  `model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_appearances` varchar(765) DEFAULT NULL,
  `model_bio_banned_countries` varchar(765) DEFAULT NULL,
  `model_was_used` varchar(255) NOT NULL DEFAULT '0',
  `model_with_blog` varchar(255) NOT NULL DEFAULT '0',
  `gone_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `spinned_url` varchar(255) DEFAULT NULL,
  `spinned_title` varchar(255) DEFAULT NULL,
  `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gallery_click_text` varchar(255) DEFAULT NULL,
  `was_spinned` varchar(255) NOT NULL DEFAULT '0',
  `cannot_spin` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_id` varchar(255) DEFAULT NULL,
  `model_bio_stars` varchar(255) DEFAULT NULL,
  `model_bio_props` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_aggregator_content_tsme;<|||||||>

CREATE TABLE `cb_aggregator_content_tsme` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) DEFAULT NULL,
  `model_orientation` varchar(255) DEFAULT NULL,
  `model_room_url` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `model_is_online` varchar(255) NOT NULL DEFAULT '0',
  `model_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_name` varchar(255) DEFAULT NULL,
  `model_bio_age` varchar(255) DEFAULT NULL,
  `model_bio_gender` varchar(255) DEFAULT NULL,
  `model_bio_preference` varchar(255) DEFAULT NULL,
  `model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_zodiac` varchar(255) DEFAULT NULL,
  `model_bio_height` varchar(255) DEFAULT NULL,
  `model_bio_weight` varchar(255) DEFAULT NULL,
  `model_bio_hair` varchar(255) DEFAULT NULL,
  `model_bio_eye` varchar(255) DEFAULT NULL,
  `model_bio_build` varchar(255) DEFAULT NULL,
  `model_bio_ethnicity` varchar(255) DEFAULT NULL,
  `model_bio_cup` varchar(255) DEFAULT NULL,
  `model_bio_pubic` varchar(255) DEFAULT NULL,
  `model_bio_measurements` varchar(255) DEFAULT NULL,
  `model_bio_attributes` varchar(255) DEFAULT NULL,
  `model_bio_body_hair` varchar(255) DEFAULT NULL,
  `model_bio_circumcised` varchar(255) DEFAULT NULL,
  `model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_display_name` varchar(255) DEFAULT NULL,
  `model_bio_spoken_languages` varchar(255) DEFAULT NULL,
  `model_bio_birthday` varchar(255) DEFAULT NULL,
  `model_bio_current_show` varchar(255) DEFAULT NULL,
  `model_bio_is_new` varchar(255) DEFAULT NULL,
  `model_bio_num_followers` varchar(255) DEFAULT NULL,
  `model_bio_is_hd` varchar(255) DEFAULT NULL,
  `model_bio_content` varchar(765) DEFAULT NULL,
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed_revshare` varchar(255) DEFAULT NULL,
  `model_bio_tags` varchar(255) DEFAULT NULL,
  `model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_appearances` varchar(765) DEFAULT NULL,
  `model_bio_banned_countries` varchar(765) DEFAULT NULL,
  `model_was_used` varchar(255) NOT NULL DEFAULT '0',
  `model_with_blog` varchar(255) NOT NULL DEFAULT '0',
  `gone_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `spinned_url` varchar(255) DEFAULT NULL,
  `spinned_title` varchar(255) DEFAULT NULL,
  `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gallery_click_text` varchar(255) DEFAULT NULL,
  `was_spinned` varchar(255) NOT NULL DEFAULT '0',
  `cannot_spin` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_id` varchar(255) DEFAULT NULL,
  `model_bio_stars` varchar(255) DEFAULT NULL,
  `model_bio_props` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_aggregator_content_xlc;<|||||||>

CREATE TABLE `cb_aggregator_content_xlc` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) DEFAULT NULL,
  `model_orientation` varchar(255) DEFAULT NULL,
  `model_room_url` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `model_is_online` varchar(255) NOT NULL DEFAULT '0',
  `model_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_name` varchar(255) DEFAULT NULL,
  `model_bio_age` varchar(255) DEFAULT NULL,
  `model_bio_gender` varchar(255) DEFAULT NULL,
  `model_bio_preference` varchar(255) DEFAULT NULL,
  `model_bio_country` varchar(255) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_zodiac` varchar(255) DEFAULT NULL,
  `model_bio_height` varchar(255) DEFAULT NULL,
  `model_bio_weight` varchar(255) DEFAULT NULL,
  `model_bio_hair` varchar(255) DEFAULT NULL,
  `model_bio_eye` varchar(255) DEFAULT NULL,
  `model_bio_build` varchar(255) DEFAULT NULL,
  `model_bio_ethnicity` varchar(255) DEFAULT NULL,
  `model_bio_cup` varchar(255) DEFAULT NULL,
  `model_bio_pubic` varchar(255) DEFAULT NULL,
  `model_bio_measurements` varchar(255) DEFAULT NULL,
  `model_bio_attributes` varchar(255) DEFAULT NULL,
  `model_bio_body_hair` varchar(255) DEFAULT NULL,
  `model_bio_circumcised` varchar(255) DEFAULT NULL,
  `model_bio_about_my_show` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_turns_me_on` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_my_expertise` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_display_name` varchar(255) DEFAULT NULL,
  `model_bio_spoken_languages` varchar(255) DEFAULT NULL,
  `model_bio_birthday` varchar(255) DEFAULT NULL,
  `model_bio_current_show` varchar(255) DEFAULT NULL,
  `model_bio_is_new` varchar(255) DEFAULT NULL,
  `model_bio_num_followers` varchar(255) DEFAULT NULL,
  `model_bio_is_hd` varchar(255) DEFAULT NULL,
  `model_bio_content` varchar(765) DEFAULT NULL,
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed` varchar(255) DEFAULT NULL,
  `model_bio_iframe_embed_revshare` varchar(255) DEFAULT NULL,
  `model_bio_tags` varchar(255) DEFAULT NULL,
  `model_bio_willingnesses` varchar(765) CHARACTER SET utf8 COLLATE utf8_bin DEFAULT NULL,
  `model_bio_appearances` varchar(765) DEFAULT NULL,
  `model_bio_banned_countries` varchar(765) DEFAULT NULL,
  `model_was_used` varchar(255) NOT NULL DEFAULT '0',
  `model_with_blog` varchar(255) NOT NULL DEFAULT '0',
  `gone_last_checked` varchar(255) NOT NULL DEFAULT '0',
  `spinned_url` varchar(255) DEFAULT NULL,
  `spinned_title` varchar(255) DEFAULT NULL,
  `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gallery_click_text` varchar(255) DEFAULT NULL,
  `was_spinned` varchar(255) NOT NULL DEFAULT '0',
  `cannot_spin` varchar(255) NOT NULL DEFAULT '0',
  `model_bio_id` varchar(255) DEFAULT NULL,
  `model_bio_stars` varchar(255) DEFAULT NULL,
  `model_bio_props` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_aggregator_status;<|||||||>

CREATE TABLE `cb_aggregator_status` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `aggregator_is_running` varchar(255) NOT NULL DEFAULT '0',
  `aggregator_last_time` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_aggregator_status VALUES("1","0","0");<|||||||>



DROP TABLE cb_auto_twitting;<|||||||>

CREATE TABLE `cb_auto_twitting` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `enable_auto_twitting` varchar(255) NOT NULL DEFAULT '0',
  `add_model_name` varchar(255) NOT NULL DEFAULT '0',
  `model_name_ratio` varchar(255) NOT NULL DEFAULT '0',
  `hashtag_ratio` varchar(255) NOT NULL DEFAULT '0',
  `link_ratio` varchar(255) NOT NULL DEFAULT '0',
  `content_ratio` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_auto_twitting VALUES("1","0","0","0","0","0","0");<|||||||>



DROP TABLE cb_categories_bc;<|||||||>

CREATE TABLE `cb_categories_bc` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) DEFAULT NULL,
  `category_slug` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  `category_ratio` varchar(255) DEFAULT NULL,
  `category_max` varchar(255) NOT NULL DEFAULT '0',
  `category_used` varchar(255) NOT NULL DEFAULT '0',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` varchar(255) DEFAULT NULL,
  `title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_categories_bc VALUES("1","Females","females","straight","0.769","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_bc VALUES("2","Lesbians","lesbians","straight","0.009","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_bc VALUES("3","Couples","couples","straight","0.076","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_bc VALUES("4","Males","males","gay","0.100","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_bc VALUES("5","Male Couples","male-couples","gay","0.003","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_bc VALUES("6","Transsexuals","transsexuals","shemale","0.037","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_bc VALUES("7","Transsexual Couples","transsexual-couples","shemale","0.006","0","0","","","","","");<|||||||>



DROP TABLE cb_categories_cabs;<|||||||>

CREATE TABLE `cb_categories_cabs` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) DEFAULT NULL,
  `category_slug` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  `category_ratio` varchar(255) DEFAULT NULL,
  `category_max` varchar(255) NOT NULL DEFAULT '0',
  `category_used` varchar(255) NOT NULL DEFAULT '0',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` varchar(255) DEFAULT NULL,
  `title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_categories_cabs VALUES("1","Boy For Girl","boy-for-girl","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_cabs VALUES("2","Gay","gay","gay","","0","0","","","","","");<|||||||>



DROP TABLE cb_categories_cb;<|||||||>

CREATE TABLE `cb_categories_cb` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) DEFAULT NULL,
  `category_slug` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` varchar(255) DEFAULT NULL,
  `title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_categories_cb VALUES("1","Female","female","straight","f","","","","");<|||||||>
INSERT INTO cb_categories_cb VALUES("2","Male","male","gay","","","","","");<|||||||>
INSERT INTO cb_categories_cb VALUES("3","Couple","couple","straight","couples","ccc","asdsdasda","ccccc","fffff");<|||||||>
INSERT INTO cb_categories_cb VALUES("4","Trans","trans","shemale","%%sitename%% %%page%% %%sep%% %%sitedesc%%","","fdgfgd","","");<|||||||>



DROP TABLE cb_categories_cg;<|||||||>

CREATE TABLE `cb_categories_cg` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) DEFAULT NULL,
  `category_slug` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  `category_ratio` varchar(255) DEFAULT NULL,
  `category_max` varchar(255) NOT NULL DEFAULT '0',
  `category_used` varchar(255) NOT NULL DEFAULT '0',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` varchar(255) DEFAULT NULL,
  `title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_categories_cg VALUES("1","Female","female","straight","0.508","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_cg VALUES("2","Male","male","gay","0.373","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_cg VALUES("3","Couple","couple","straight","0.050","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_cg VALUES("4","Trans","trans","shemale","0.069","0","0","","","","","");<|||||||>



DROP TABLE cb_categories_il;<|||||||>

CREATE TABLE `cb_categories_il` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) DEFAULT NULL,
  `category_slug` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  `category_ratio` varchar(255) DEFAULT NULL,
  `category_max` varchar(255) NOT NULL DEFAULT '0',
  `category_used` varchar(255) NOT NULL DEFAULT '0',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` varchar(255) DEFAULT NULL,
  `title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_categories_il VALUES("1","Amateurs","amateurs","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_il VALUES("2","Asians","asians","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_il VALUES("3","BBW","bbw","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_il VALUES("4","Black","black","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_il VALUES("5","Boobs","boobs","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_il VALUES("6","Fetish","fetish","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_il VALUES("7","Gay","gay","gay","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_il VALUES("8","Hardcore","hardcore","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_il VALUES("9","Latina","latina","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_il VALUES("10","Lesbians","lesbians","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_il VALUES("11","Milf","milf","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_il VALUES("12","Coeds","coeds","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_il VALUES("13","Tranny","tranny","shemale","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_il VALUES("14","Indian","indian","straight","","0","0","","","","","");<|||||||>



DROP TABLE cb_categories_lj;<|||||||>

CREATE TABLE `cb_categories_lj` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) DEFAULT NULL,
  `category_slug` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  `category_ratio` varchar(255) DEFAULT NULL,
  `category_max` varchar(255) NOT NULL DEFAULT '0',
  `category_used` varchar(255) NOT NULL DEFAULT '0',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` varchar(255) DEFAULT NULL,
  `title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_categories_lj VALUES("1","Girl","girl","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_lj VALUES("2","Hot Flirt","hot-flirt","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_lj VALUES("3","Soul Mate","soul-mate","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_lj VALUES("4","Lesbian","lesbian","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_lj VALUES("5","Mature Woman","mature-woman","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_lj VALUES("6","Fetish","fetish","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_lj VALUES("7","Couple","couple","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_lj VALUES("8","Boy For Girl","boy-for-girl","straight","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_lj VALUES("9","Gay","gay","gay","","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_lj VALUES("10","Transgendered","transgendered","shemale","","0","0","","","","","");<|||||||>



DROP TABLE cb_categories_lvsa;<|||||||>

CREATE TABLE `cb_categories_lvsa` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) DEFAULT NULL,
  `category_slug` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  `category_ratio` varchar(255) DEFAULT NULL,
  `category_max` varchar(255) NOT NULL DEFAULT '0',
  `category_used` varchar(255) NOT NULL DEFAULT '0',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` varchar(255) DEFAULT NULL,
  `title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_categories_lvsa VALUES("10","Transgendered","transgendered","shemale","","0","0","","","","","");<|||||||>



DROP TABLE cb_categories_matc;<|||||||>

CREATE TABLE `cb_categories_matc` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) DEFAULT NULL,
  `category_slug` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  `category_ratio` varchar(255) DEFAULT NULL,
  `category_max` varchar(255) NOT NULL DEFAULT '0',
  `category_used` varchar(255) NOT NULL DEFAULT '0',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` varchar(255) DEFAULT NULL,
  `title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_categories_matc VALUES("1","Mature Woman","mature-woman","straight","","0","0","","","","","");<|||||||>



DROP TABLE cb_categories_mtrc;<|||||||>

CREATE TABLE `cb_categories_mtrc` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) DEFAULT NULL,
  `category_slug` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  `category_ratio` varchar(255) DEFAULT NULL,
  `category_max` varchar(255) NOT NULL DEFAULT '0',
  `category_used` varchar(255) NOT NULL DEFAULT '0',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` varchar(255) DEFAULT NULL,
  `title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_categories_mtrc VALUES("1","Transgendered","transgendered","shemale","","0","0","","","","","");<|||||||>



DROP TABLE cb_categories_sm;<|||||||>

CREATE TABLE `cb_categories_sm` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) DEFAULT NULL,
  `category_slug` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  `category_ratio` varchar(255) DEFAULT NULL,
  `category_max` varchar(255) NOT NULL DEFAULT '0',
  `category_used` varchar(255) NOT NULL DEFAULT '0',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` varchar(255) DEFAULT NULL,
  `title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `category_name_select` (`category_name`,`category_orientation`)
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_categories_sm VALUES("1","Anal Sex","anal-sex","straight","0.064","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("2","Asian","asian-girls","straight","0.006","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("3","Babes","babes","straight","0.042","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("4","BBW","bbw","straight","0.005","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("5","Big Tits","big-tits","straight","0.011","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("6","Blonde","blonde-girls","straight","0.023","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("7","Bondage","bondage","straight","0.007","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("8","Brunette","brunette-girls","straight","0.080","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("9","Co-eds","co-eds","straight","0.037","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("10","Couples","straight-couples","straight","0.003","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("11","Curvy","curvy","straight","0.014","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("12","Ebony","ebony-girls","straight","0.014","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("13","Feet Fetish","feet-fetish","straight","0.091","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("14","Granny","granny","straight","0.001","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("15","Group Sex","group-sex","straight","0.001","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("16","Hairy Pussy","hairy-girls","straight","0.010","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("17","Housewives","housewives","straight","0.044","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("18","Huge Tits","huge-tits","straight","0.003","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("19","Latina","latin-girls","straight","0.030","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("20","Leather","leather","straight","0.016","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("21","Lesbian","lesbian-couples","straight","0.002","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("22","Mature","mature-women","straight","0.019","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("23","Medium Tits","medium-tits","straight","0.048","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("24","Muscle","muscle-girls","straight","0.001","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("25","Non-Nude","girlfriends","straight","0.005","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("26","Petite Body","petite-girls","straight","0.042","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("27","Pornstar","pornstars","straight","0.001","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("28","Pregnant","pregnant-women","straight","0.003","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("29","Redhead","redhead-girls","straight","0.008","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("30","Shaved Pussy","shaved","straight","0.074","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("31","Small Tits","small-tits","straight","0.052","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("32","Smoking","smoking-cigars","straight","0.037","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("33","Teen 18+","teen-girls","straight","0.021","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("34","Toys","girls-with-toys","straight","0.092","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("35","Transgender","trannys","shemale","0.004","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("36","Transsexual","shemales","shemale","0.005","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("37","Trimmed Pussy","trimmed","straight","0.029","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("38","White Girls","white-girls","straight","0.055","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("39","Alternative","alternative","gay","0.108","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("40","Anal Sex","anal-guys","gay","0.096","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("41","Asian","asian-guys","gay","0.006","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("42","Athletic","athletic-guys","gay","0.087","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("43","BDSM","BDSM-guys","gay","0.013","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("44","Bears","bears","gay","0.025","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("45","Big Cock","bigcock","gay","0.019","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("46","Bisexual","bi-guys","gay","0.095","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("47","Black","black-guys","gay","0.022","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("48","Couples","gay-couples","gay","0.016","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("49","Daddy","daddy","gay","0.019","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("50","Frat Boys","frat-boys","gay","0.078","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("51","Gay","gay","gay","0.100","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("52","Guy Next Door","guynextdoor","gay","0.000","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("53","Latino","latino","gay","0.061","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("54","Mature","mature","gay","0.012","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("55","Muscle","muscle-men","gay","0.061","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("56","Non-Nude","guy-friends","gay","0.001","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("57","Straight","straight-guys","gay","0.028","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_sm VALUES("58","Uncut","uncut","gay","0.152","0","0","","","","","");<|||||||>



DROP TABLE cb_categories_stme;<|||||||>

CREATE TABLE `cb_categories_stme` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) DEFAULT NULL,
  `category_slug` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  `category_ratio` varchar(255) DEFAULT NULL,
  `category_max` varchar(255) NOT NULL DEFAULT '0',
  `category_used` varchar(255) NOT NULL DEFAULT '0',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` varchar(255) DEFAULT NULL,
  `title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `category_name_select` (`category_name`,`category_orientation`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_categories_stme VALUES("1","Alternative","alternative","gay","0.108","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("2","Anal Sex","anal-guys","gay","0.096","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("3","Asian","asian-guys","gay","0.006","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("4","Athletic","athletic-guys","gay","0.087","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("5","BDSM","BDSM-guys","gay","0.013","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("6","Bears","bears","gay","0.025","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("7","Big Cock","bigcock","gay","0.019","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("8","Bisexual","bi-guys","gay","0.095","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("9","Black","black-guys","gay","0.022","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("10","Couples","gay-couples","gay","0.016","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("11","Daddy","daddy","gay","0.019","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("12","Frat Boys","frat-boys","gay","0.078","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("13","Gay","gay","gay","0.100","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("14","Guy Next Door","guynextdoor","gay","0.000","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("15","Latino","latino","gay","0.061","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("16","Mature","mature","gay","0.012","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("17","Muscle","muscle-men","gay","0.061","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("18","Non-Nude","guy-friends","gay","0.001","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("19","Straight","straight-guys","gay","0.028","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_stme VALUES("20","Uncut","uncut","gay","0.152","0","0","","","","","");<|||||||>



DROP TABLE cb_categories_tsme;<|||||||>

CREATE TABLE `cb_categories_tsme` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) DEFAULT NULL,
  `category_slug` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  `category_ratio` varchar(255) DEFAULT NULL,
  `category_max` varchar(255) NOT NULL DEFAULT '0',
  `category_used` varchar(255) NOT NULL DEFAULT '0',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` varchar(255) DEFAULT NULL,
  `title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `category_name_select` (`category_name`,`category_orientation`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_categories_tsme VALUES("1","Transgender","trannys","shemale","0.004","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_tsme VALUES("2","Transsexual","shemales","shemale","0.005","0","0","","","","","");<|||||||>



DROP TABLE cb_categories_xlc;<|||||||>

CREATE TABLE `cb_categories_xlc` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) DEFAULT NULL,
  `category_slug` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  `category_ratio` varchar(255) DEFAULT NULL,
  `category_max` varchar(255) NOT NULL DEFAULT '0',
  `category_used` varchar(255) NOT NULL DEFAULT '0',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_desc` varchar(255) DEFAULT NULL,
  `title_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_categories_xlc VALUES("1","Boys","boys","gay","0.769","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_xlc VALUES("2","Couples","couples","straight","0.009","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_xlc VALUES("3","Fetish","fetish","straight","0.076","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_xlc VALUES("4","Girls","girls","straight","0.100","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_xlc VALUES("5","Ladies","ladies","straight","0.003","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_xlc VALUES("6","Lesbians","lesbians","straight","0.037","0","0","","","","","");<|||||||>
INSERT INTO cb_categories_xlc VALUES("7","Transexual","transexual","shemale","0.037","0","0","","","","","");<|||||||>



DROP TABLE cb_category_targeting;<|||||||>

CREATE TABLE `cb_category_targeting` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `targeting_category` varchar(255) DEFAULT NULL,
  `category_name` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_category_twitter;<|||||||>

CREATE TABLE `cb_category_twitter` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `account_id` varchar(255) NOT NULL DEFAULT '0',
  `targeting_category` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_chimp_rewritter;<|||||||>

CREATE TABLE `cb_chimp_rewritter` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `enable_chimp_rewritter_content` varchar(255) NOT NULL DEFAULT '0',
  `enable_chimp_rewritter_twitter` varchar(255) NOT NULL DEFAULT '0',
  `cr_account_email` varchar(255) DEFAULT NULL,
  `cr_api_key` varchar(255) DEFAULT NULL,
  `cr_aid` varchar(255) DEFAULT NULL,
  `cr_synonym_replacement_quality` varchar(255) NOT NULL DEFAULT '0',
  `cr_phrase_replacement_quality` varchar(255) NOT NULL DEFAULT '0',
  `cr_rewrite_sentences` varchar(255) NOT NULL DEFAULT '0',
  `cr_reorder_paragraphs` varchar(255) NOT NULL DEFAULT '0',
  `cr_credit_left` varchar(255) NOT NULL DEFAULT '0',
  `display_auto_content` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_chimp_rewritter VALUES("1","0","0","sadasdsad@dsads.com","sdaaaaaaaaaaaaa","sdaaaaaaaaa","3","3","1","0","0","1");<|||||||>



DROP TABLE cb_content_blog_names;<|||||||>

CREATE TABLE `cb_content_blog_names` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_batch` varchar(255) NOT NULL DEFAULT '0',
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `blog_names` varchar(765) DEFAULT NULL,
  `blog_titles` varchar(255) DEFAULT NULL,
  `text_orientation` varchar(255) DEFAULT NULL,
  `used_time` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `blog_names` (`blog_names`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_content_clicked_links;<|||||||>

CREATE TABLE `cb_content_clicked_links` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_batch` varchar(255) NOT NULL DEFAULT '0',
  `clicked_links` varchar(765) DEFAULT NULL,
  `text_orientation` varchar(255) DEFAULT NULL,
  `used_time` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `clicked_links` (`clicked_links`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_content_post_content;<|||||||>

CREATE TABLE `cb_content_post_content` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_batch` varchar(255) NOT NULL DEFAULT '0',
  `post_content` varchar(765) DEFAULT NULL,
  `text_orientation` varchar(255) DEFAULT NULL,
  `used_time` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `post_content` (`post_content`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_content_post_titles;<|||||||>

CREATE TABLE `cb_content_post_titles` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_batch` varchar(255) NOT NULL DEFAULT '0',
  `post_titles` varchar(255) DEFAULT NULL,
  `text_orientation` varchar(255) DEFAULT NULL,
  `used_time` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_content_twitter_post;<|||||||>

CREATE TABLE `cb_content_twitter_post` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_batch` varchar(255) NOT NULL DEFAULT '0',
  `twitter_post` varchar(765) DEFAULT NULL,
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `text_orientation` varchar(255) DEFAULT NULL,
  `used_time` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `twitter_post` (`twitter_post`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_display_targeting;<|||||||>

CREATE TABLE `cb_display_targeting` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `targeting_category` varchar(255) DEFAULT NULL,
  `category_name` varchar(255) DEFAULT NULL,
  `category_orientation` varchar(255) DEFAULT NULL,
  `category_gender` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_footer_links;<|||||||>

CREATE TABLE `cb_footer_links` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `anchor_name` varchar(255) DEFAULT NULL,
  `site_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `site_url` (`site_url`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_galleries;<|||||||>

CREATE TABLE `cb_galleries` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `model_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `gallery_name` varchar(255) DEFAULT NULL,
  `gallery_title` varchar(255) DEFAULT NULL,
  `gallery_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gallery_click_link` varchar(255) DEFAULT NULL,
  `gallery_click_text` varchar(255) DEFAULT NULL,
  `model_status` varchar(255) NOT NULL DEFAULT '1',
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_id` (`model_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_online_models;<|||||||>

CREATE TABLE `cb_online_models` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `model_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) DEFAULT NULL,
  `model_orientation` varchar(255) DEFAULT NULL,
  `model_room_url` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `bitly_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url` varchar(255) DEFAULT NULL,
  `model_bio_chat_room_url_revshare` varchar(255) DEFAULT NULL,
  `tweet_number` varchar(255) NOT NULL DEFAULT '0',
  `is_offline` varchar(255) NOT NULL DEFAULT '0',
  `last_offline_time` varchar(255) NOT NULL DEFAULT '0',
  `is_online` varchar(255) NOT NULL DEFAULT '0',
  `last_online_time` varchar(255) NOT NULL DEFAULT '0',
  `last_checked` varchar(255) NOT NULL DEFAULT '0',
  `spinned_url` varchar(255) DEFAULT NULL,
  `spinned_title` varchar(255) DEFAULT NULL,
  `spinned_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `was_spinned` varchar(255) NOT NULL DEFAULT '0',
  `cannot_spin` varchar(255) NOT NULL DEFAULT '0',
  `last_tweet_time` varchar(255) NOT NULL DEFAULT '0',
  `model_status` varchar(255) NOT NULL DEFAULT '1',
  `model_bio_banned_countries` varchar(765) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_posts;<|||||||>

CREATE TABLE `cb_posts` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `post_id` varchar(255) NOT NULL DEFAULT '0',
  `model_id` varchar(255) NOT NULL DEFAULT '0',
  `post_title` varchar(255) DEFAULT NULL,
  `post_content` varchar(765) DEFAULT NULL,
  `post_link` varchar(255) DEFAULT NULL,
  `post_image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_process_status;<|||||||>

CREATE TABLE `cb_process_status` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_builder_is_running` varchar(255) NOT NULL DEFAULT '0',
  `blog_builder_last_time` varchar(255) NOT NULL DEFAULT '0',
  `aggregator_is_running` varchar(255) NOT NULL DEFAULT '0',
  `aggregator_last_time` varchar(255) NOT NULL DEFAULT '0',
  `content_creator_is_running` varchar(255) NOT NULL DEFAULT '0',
  `content_creator_last_time` varchar(255) NOT NULL DEFAULT '0',
  `blog_poster_is_running` varchar(255) NOT NULL DEFAULT '0',
  `blog_poster_last_time` varchar(255) NOT NULL DEFAULT '0',
  `twitter_poster_is_running` varchar(255) NOT NULL DEFAULT '0',
  `twitter_poster_last_time` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_process_status VALUES("1","0","0","0","0","0","0","0","0","0","0");<|||||||>



DROP TABLE cb_proxy_list;<|||||||>

CREATE TABLE `cb_proxy_list` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `proxies` varchar(255) DEFAULT NULL,
  `last_used` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `proxies` (`proxies`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_rejected_models;<|||||||>

CREATE TABLE `cb_rejected_models` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `model_name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_script_settings;<|||||||>

CREATE TABLE `cb_script_settings` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `number_of_blogs` varchar(255) NOT NULL DEFAULT '0',
  `minimum_posts` varchar(255) NOT NULL DEFAULT '0',
  `number_of_posts` varchar(255) DEFAULT NULL,
  `select_permalinks` varchar(255) NOT NULL DEFAULT '0',
  `use_proxies` varchar(255) NOT NULL DEFAULT '0',
  `image_folder` varchar(255) DEFAULT NULL,
  `select_index_file` varchar(255) DEFAULT NULL,
  `gallery_folder` varchar(255) DEFAULT NULL,
  `trade_script` varchar(255) DEFAULT NULL,
  `category_targeting` varchar(255) NOT NULL DEFAULT '0',
  `select_aggregator` varchar(255) NOT NULL DEFAULT '0',
  `white_label_url` varchar(255) DEFAULT NULL,
  `max_online_models` varchar(255) NOT NULL DEFAULT '0',
  `online_table_builded` varchar(255) NOT NULL DEFAULT '0',
  `online_builded_time` varchar(255) NOT NULL DEFAULT '0',
  `enable_filler_content` varchar(255) NOT NULL DEFAULT '0',
  `which_filler_content` varchar(255) NOT NULL DEFAULT '0',
  `truncate_filler_content` varchar(255) NOT NULL DEFAULT '0',
  `current_url` varchar(255) DEFAULT NULL,
  `enable_sub_directory` varchar(255) NOT NULL DEFAULT '0',
  `sub_directory_folder` varchar(255) DEFAULT NULL,
  `affiliate_url` varchar(255) DEFAULT NULL,
  `program_type` varchar(255) NOT NULL DEFAULT '0',
  `display_type` varchar(255) NOT NULL DEFAULT '0',
  `tracking_code` varchar(255) DEFAULT NULL,
  `display_auto_content` varchar(255) NOT NULL DEFAULT '0',
  `remove_russian_text` varchar(255) NOT NULL DEFAULT '0',
  `image_type` varchar(255) DEFAULT NULL,
  `max_fetch_number` varchar(255) NOT NULL DEFAULT '0',
  `display_auto_urls` varchar(255) NOT NULL DEFAULT '0',
  `hotlink_pics` varchar(255) NOT NULL DEFAULT '0',
  `download_image` varchar(255) NOT NULL DEFAULT '0',
  `update_data` varchar(255) NOT NULL DEFAULT '1',
  `enable_seo_image` varchar(255) NOT NULL DEFAULT '0',
  `seo_image_name` varchar(255) DEFAULT NULL,
  `auto_title_size` varchar(255) NOT NULL DEFAULT '0',
  `select_image_alt` varchar(255) NOT NULL DEFAULT '0',
  `clean_database` varchar(255) NOT NULL DEFAULT '1',
  `delete_delay` varchar(255) NOT NULL DEFAULT '0',
  `create_backup_files` varchar(255) NOT NULL DEFAULT '0',
  `compress_backup_files` varchar(255) NOT NULL DEFAULT '0',
  `db_cleaner_enable_time` varchar(255) NOT NULL DEFAULT '0',
  `db_cleaner_has_run` varchar(255) NOT NULL DEFAULT '0',
  `not_found_display_type` varchar(255) NOT NULL DEFAULT '0',
  `not_found_category` varchar(255) NOT NULL DEFAULT '0',
  `enable_site_map` varchar(255) NOT NULL DEFAULT '1',
  `check_frequency` varchar(255) NOT NULL DEFAULT 'weekly',
  `priority` varchar(255) NOT NULL DEFAULT '0.60',
  `max_records` varchar(255) NOT NULL DEFAULT '200',
  `ping_google` varchar(255) NOT NULL DEFAULT '1',
  `ping_frequency` varchar(255) NOT NULL DEFAULT '24',
  `ping_time` varchar(255) DEFAULT NULL,
  `select_theme` varchar(255) NOT NULL DEFAULT 'robo-default',
  `enable_tag_filtering` varchar(255) NOT NULL DEFAULT '0',
  `tag_filter` varchar(255) DEFAULT NULL,
  `enable_tag_page` varchar(255) NOT NULL DEFAULT '0',
  `related_models` varchar(255) NOT NULL DEFAULT '0',
  `max_number_backup_files` varchar(255) NOT NULL DEFAULT '1',
  `cam_site` varchar(255) NOT NULL DEFAULT '0',
  `use_https` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_script_settings VALUES("1","50","0","1","1","0","/img/","","/cam/","","0","2","","500","0","0","1","0","0","http://csb-3.demo2.webcam","0","","xK6DM","2","2","","0","0","","0","0","1","0","1","0","","1","0","1","172800","0","0","1506188175","0","2","1","0","weekly","0.60","200","1","24","","robo-black","0","","0","0","1","1","");<|||||||>



DROP TABLE cb_shorten_links;<|||||||>

CREATE TABLE `cb_shorten_links` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `model_room_url` varchar(255) DEFAULT NULL,
  `shorten_link` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_room_url` (`model_room_url`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_statistics;<|||||||>

CREATE TABLE `cb_statistics` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` varchar(255) NOT NULL DEFAULT '0',
  `blog_name` varchar(255) DEFAULT NULL,
  `model_id` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `blog_category` varchar(255) DEFAULT NULL,
  `blog_orientation` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `blog_was_created` varchar(255) NOT NULL DEFAULT '0',
  `blog_created_time` varchar(255) NOT NULL DEFAULT '0',
  `number_of_posts` varchar(255) NOT NULL DEFAULT '0',
  `last_posted` varchar(255) NOT NULL DEFAULT '0',
  `blog_status` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_template_settings;<|||||||>

CREATE TABLE `cb_template_settings` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `display_bio_blogs` varchar(255) NOT NULL DEFAULT '0',
  `display_bio_posts` varchar(255) NOT NULL DEFAULT '0',
  `affiliate_url` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `directory_display_header_banner` varchar(255) NOT NULL DEFAULT '0',
  `directory_header_banner_path` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `directory_header_banner_url` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `directory_display_footer_banner` varchar(255) NOT NULL DEFAULT '0',
  `directory_footer_banner_path` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `directory_footer_banner_url` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `blog_display_header_banner` varchar(255) NOT NULL DEFAULT '0',
  `blog_header_banner_path` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `blog_header_banner_url` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `blog_display_sidebar_banner` varchar(255) NOT NULL DEFAULT '0',
  `blog_sidebar_banner_path` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `blog_sidebar_banner_url` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `blog_display_footer_banner` varchar(255) NOT NULL DEFAULT '0',
  `blog_footer_banner_path` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `blog_footer_banner_url` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `post_display_header_banner` varchar(255) NOT NULL DEFAULT '0',
  `post_header_banner_path` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `post_header_banner_url` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `post_display_footer_banner` varchar(255) NOT NULL DEFAULT '0',
  `post_footer_banner_path` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `post_footer_banner_url` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `enable_tags` varchar(255) NOT NULL DEFAULT '0',
  `current_url` varchar(255) DEFAULT NULL,
  `number_of_thumbs` varchar(255) NOT NULL DEFAULT '0',
  `display_footer_links` varchar(255) NOT NULL DEFAULT '0',
  `display_randomly` varchar(255) NOT NULL DEFAULT '0',
  `enable_sub_directory` varchar(255) NOT NULL DEFAULT '0',
  `sub_directory_folder` varchar(255) DEFAULT NULL,
  `use_spinned_text` varchar(255) NOT NULL DEFAULT '0',
  `display_type` varchar(255) NOT NULL DEFAULT '0',
  `hotlink_pics` varchar(255) NOT NULL DEFAULT '0',
  `gallery_folder` varchar(255) DEFAULT NULL,
  `index_header_js` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `index_footer_js` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `index_before_header` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `index_after_footer` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gal_header_js` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gal_footer_js` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gal_before_header` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `gal_after_footer` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `number_of_thumbs_gals` varchar(255) NOT NULL DEFAULT '0',
  `display_filler_404` varchar(255) NOT NULL DEFAULT '0',
  `enable_filler_iframe` varchar(255) NOT NULL DEFAULT '0',
  `not_found_display_type` varchar(255) NOT NULL DEFAULT '0',
  `not_found_category` varchar(255) NOT NULL DEFAULT '0',
  `select_theme` varchar(255) NOT NULL DEFAULT 'robo-default',
  `enable_tag_filtering` varchar(255) NOT NULL DEFAULT '0',
  `tag_filter` varchar(255) DEFAULT NULL,
  `enable_tag_page` varchar(255) NOT NULL DEFAULT '0',
  `related_models` varchar(255) NOT NULL DEFAULT '0',
  `cam_site` varchar(255) NOT NULL DEFAULT '0',
  `display_powered_by` varchar(255) NOT NULL DEFAULT '0',
  `your_affiliate_id` varchar(255) DEFAULT NULL,
  `cb_which_iframe` varchar(255) NOT NULL DEFAULT '1',
  `iframe_tracking_code` varchar(255) DEFAULT NULL,
  `index_thumbs_size` int(11) NOT NULL DEFAULT '1',
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_template_settings VALUES("1","0","0","xK6DM","0","","","0","","","0","","","0","","","0","","","0","","","0","","","0","http://csb-3.demo2.webcam","30","1","1","0","","0","2","1","/cam/","","","","","","","","","20","1","2","2","1","robo-black","0","","0","0","1","0","","1","","1");<|||||||>



DROP TABLE cb_text_blog_names;<|||||||>

CREATE TABLE `cb_text_blog_names` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_names` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `text_orientation` varchar(255) DEFAULT NULL,
  `text_permutations` varchar(255) NOT NULL DEFAULT '0',
  `text_used` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_text_clicked_links;<|||||||>

CREATE TABLE `cb_text_clicked_links` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `clicked_links` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `text_orientation` varchar(255) DEFAULT NULL,
  `text_permutations` varchar(255) NOT NULL DEFAULT '0',
  `text_used` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_text_post_content;<|||||||>

CREATE TABLE `cb_text_post_content` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `post_content` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `text_orientation` varchar(255) DEFAULT NULL,
  `text_permutations` varchar(255) NOT NULL DEFAULT '0',
  `text_used` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_text_post_titles;<|||||||>

CREATE TABLE `cb_text_post_titles` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `post_titles` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `text_orientation` varchar(255) DEFAULT NULL,
  `text_permutations` varchar(255) NOT NULL DEFAULT '0',
  `text_used` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_text_twitter_post;<|||||||>

CREATE TABLE `cb_text_twitter_post` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `twitter_post` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `text_orientation` varchar(255) DEFAULT NULL,
  `text_permutations` varchar(255) NOT NULL DEFAULT '0',
  `text_used` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_theme;<|||||||>

CREATE TABLE `cb_theme` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `no_index` varchar(255) NOT NULL DEFAULT '0',
  `site_title` varchar(255) DEFAULT NULL,
  `meta_description_index` varchar(255) DEFAULT NULL,
  `meta_description_galleries` varchar(255) DEFAULT NULL,
  `enable_header_links` varchar(255) NOT NULL DEFAULT '0',
  `header_link_anchor_1` varchar(255) DEFAULT NULL,
  `header_link_url_1` varchar(255) DEFAULT NULL,
  `header_link_anchor_2` varchar(255) DEFAULT NULL,
  `header_link_url_2` varchar(255) DEFAULT NULL,
  `header_link_anchor_3` varchar(255) DEFAULT NULL,
  `header_link_url_3` varchar(255) DEFAULT NULL,
  `header_link_anchor_4` varchar(255) DEFAULT NULL,
  `header_link_url_4` varchar(255) DEFAULT NULL,
  `header_link_anchor_5` varchar(255) DEFAULT NULL,
  `header_link_url_5` varchar(255) DEFAULT NULL,
  `header_link_anchor_6` varchar(255) DEFAULT NULL,
  `header_link_url_6` varchar(255) DEFAULT NULL,
  `footer_left_title` varchar(255) DEFAULT NULL,
  `footer_left_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_right_img_link` varchar(255) DEFAULT NULL,
  `footer_right_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_right_button_text` varchar(255) DEFAULT NULL,
  `footer_right_button_link` varchar(255) DEFAULT NULL,
  `enable_site_map` varchar(255) NOT NULL DEFAULT '1',
  `select_theme` varchar(255) NOT NULL DEFAULT 'robo-default',
  `custom_theme_color` varchar(255) DEFAULT NULL,
  `enable_logo_image` varchar(255) NOT NULL DEFAULT '0',
  `logo_text` varchar(255) NOT NULL DEFAULT 'My Cam Site',
  `logo_image` varchar(255) DEFAULT NULL,
  `cache_index` varchar(255) NOT NULL DEFAULT '0',
  `cache_time` varchar(255) NOT NULL DEFAULT '360',
  `cache_gallery` varchar(255) NOT NULL DEFAULT '0',
  `cache_time_gallery` varchar(255) NOT NULL DEFAULT '480',
  `enable_tag_filtering` varchar(255) NOT NULL DEFAULT '0',
  `tag_filter` varchar(255) DEFAULT NULL,
  `related_models` varchar(255) NOT NULL DEFAULT '0',
  `enable_tag_page` varchar(255) NOT NULL DEFAULT '0',
  `seo_sep` varchar(255) NOT NULL DEFAULT '1',
  `robots_index_tags` varchar(255) NOT NULL DEFAULT '1',
  `robots_follow_tags` varchar(255) NOT NULL DEFAULT '1',
  `robots_index_tag_page` varchar(255) NOT NULL DEFAULT '1',
  `robots_follow_tag_page` varchar(255) NOT NULL DEFAULT '1',
  `robots_index_pagination` varchar(255) NOT NULL DEFAULT '1',
  `robots_follow_pagination` varchar(255) NOT NULL DEFAULT '1',
  `robots_index_category_page` varchar(255) NOT NULL DEFAULT '1',
  `robots_follow_category_page` varchar(255) NOT NULL DEFAULT '1',
  `no_follow_footer_links` varchar(255) NOT NULL DEFAULT '1',
  `no_follow_aff_links` varchar(255) NOT NULL DEFAULT '0',
  `site_description` varchar(255) DEFAULT NULL,
  `site_title_syntax` varchar(765) NOT NULL DEFAULT '%%sitename%% %%page%% %%sep%% %%sitedesc%%',
  `enable_category_meta_title` varchar(255) NOT NULL DEFAULT '0',
  `meta_title_female` varchar(255) DEFAULT NULL,
  `gallery_title_syntax` varchar(765) NOT NULL DEFAULT '%%title%% %%sep%% %%sitename%%',
  `tags_title` varchar(255) DEFAULT NULL,
  `tag_title_syntax` varchar(765) NOT NULL DEFAULT '%%tag%% %%page%% %%sep%% %%sitename%%',
  `contact_us_title` varchar(255) DEFAULT NULL,
  `about_us_title` varchar(255) DEFAULT NULL,
  `enable_category_meta_desc` varchar(255) NOT NULL DEFAULT '0',
  `meta_desc_tags` varchar(255) DEFAULT NULL,
  `meta_desc_tag` varchar(255) DEFAULT NULL,
  `meta_desc_contact_us` varchar(255) DEFAULT NULL,
  `meta_desc_about_us` varchar(255) DEFAULT NULL,
  `enable_top_content_title` varchar(255) NOT NULL DEFAULT '0',
  `top_content_title` varchar(255) DEFAULT NULL,
  `enable_top_content_title_gals` varchar(255) NOT NULL DEFAULT '1',
  `top_content_title_gals` varchar(255) NOT NULL DEFAULT ':TITLE:',
  `enable_tags_title` varchar(255) NOT NULL DEFAULT '0',
  `top_content_title_tags` varchar(255) DEFAULT NULL,
  `enable_tag_title` varchar(255) NOT NULL DEFAULT '0',
  `top_content_title_tag` varchar(255) DEFAULT NULL,
  `enable_contact_us` varchar(255) NOT NULL DEFAULT '0',
  `top_content_title_cu` varchar(255) NOT NULL DEFAULT 'Contact Us',
  `contact_us_email` varchar(255) DEFAULT NULL,
  `enable_about_us` varchar(255) NOT NULL DEFAULT '0',
  `top_content_title_au` varchar(255) NOT NULL DEFAULT 'About Us',
  `display_header_text` varchar(255) NOT NULL DEFAULT '0',
  `index_header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `enable_header_text_category` varchar(255) NOT NULL DEFAULT '0',
  `display_footer_text` varchar(255) NOT NULL DEFAULT '0',
  `index_footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `enable_footer_text_category` varchar(255) NOT NULL DEFAULT '0',
  `display_gallery_text` varchar(255) NOT NULL DEFAULT '0',
  `gallery_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `display_header_text_tags` varchar(255) NOT NULL DEFAULT '0',
  `tags_header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `display_footer_text_tags` varchar(255) NOT NULL DEFAULT '0',
  `tags_footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `display_header_text_tag` varchar(255) NOT NULL DEFAULT '0',
  `tag_header_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `display_footer_text_tag` varchar(255) NOT NULL DEFAULT '0',
  `tag_footer_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `contact_us_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `about_us_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `footer_warning_text` longtext CHARACTER SET utf8 COLLATE utf8_bin,
  `infinite_by_button` varchar(255) NOT NULL DEFAULT '1',
  `background_theme_color` varchar(255) DEFAULT NULL,
  `social_sidebar` varchar(255) NOT NULL DEFAULT '1',
  `header_bar_color` varchar(255) DEFAULT NULL,
  `thumb_back_color` varchar(255) DEFAULT NULL,
  `thumb_link_color` varchar(255) DEFAULT NULL,
  `thumb_text_color` varchar(255) DEFAULT NULL,
  `footer_back_color` varchar(255) DEFAULT NULL,
  `footer_text_color` varchar(255) DEFAULT NULL,
  `logo_font` varchar(255) DEFAULT NULL,
  `site_font` varchar(255) DEFAULT NULL,
  `sidebar_back_color` varchar(255) DEFAULT NULL,
  `bio_back_color` varchar(255) DEFAULT NULL,
  `enable_title_category` int(11) NOT NULL,
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_theme VALUES("1","1","My Cam Site","Currently Pregnant Camgirls, See Sexy Women with Big Bellies Now","The best galleries with :NAME:","1","Link 1","#","","","","","","","","","","","","","","","","","0","robo-black","663515","1","","logo-custom.png","1","360","1","480","0","","0","0","1","1","1","1","1","1","1","1","1","1","1","Best Cam Site Ever","%%sitename%% %%page%% %%sep%% %%sitedesc%%","1","","%%title%% %%sep%% %%sitename%%","My Tags Page","%%tag%% %%page%% %%sep%% %%sitename%%","Contact Us  | My Cam Site","About Us  | My Cam Site","1","The best tags","Watch the best :TAG: galleries around","Contact us here","About us here","0","","1",":TITLE:","1","My Tags Page","1","My Cam Site","1","Contact Us","info@roboscripts.net","1","About Us","1","dasasdasd","1","0","","1","1","adssadasdads","1","asdsadsad","1","asdsdasad","1","asdasdsad","1","adssdasad","asdasdasd","asdsadasd","","1","","1","","","","","","","","","","","1");<|||||||>



DROP TABLE cb_tweet_by_models;<|||||||>

CREATE TABLE `cb_tweet_by_models` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `model_id` varchar(255) NOT NULL DEFAULT '0',
  `model_category` varchar(255) NOT NULL DEFAULT '0',
  `model_name` varchar(255) DEFAULT NULL,
  `model_thumbnail` varchar(255) DEFAULT NULL,
  `model_img_path` varchar(255) DEFAULT NULL,
  `model_status` varchar(255) NOT NULL DEFAULT '0',
  `model_was_fetched` varchar(255) NOT NULL DEFAULT '0',
  `model_fetched_time` varchar(255) NOT NULL DEFAULT '0',
  `bitly_url` varchar(255) DEFAULT NULL,
  `tweet_number` varchar(255) NOT NULL DEFAULT '0',
  `is_offline` varchar(255) NOT NULL DEFAULT '0',
  `last_offline_time` varchar(255) NOT NULL DEFAULT '0',
  `is_online` varchar(255) NOT NULL DEFAULT '0',
  `last_online_time` varchar(255) NOT NULL DEFAULT '0',
  `last_checked` varchar(255) NOT NULL DEFAULT '0',
  `last_tweet_time` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `model_name` (`model_name`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_tweet_hashtags;<|||||||>

CREATE TABLE `cb_tweet_hashtags` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `tweet_hashtag` varchar(255) DEFAULT NULL,
  `model_category` varchar(255) NOT NULL DEFAULT '0',
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `tweet_hashtags_select` (`tweet_hashtag`,`model_category`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_tweet_invite_wrapper;<|||||||>

CREATE TABLE `cb_tweet_invite_wrapper` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `tweet_invite_wrapper` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `tweet_invite_wrapper` (`tweet_invite_wrapper`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_tweet_name_wrapper;<|||||||>

CREATE TABLE `cb_tweet_name_wrapper` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `tweet_name_wrapper` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`),
  UNIQUE KEY `tweet_name_wrapper` (`tweet_name_wrapper`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_twitter_posts;<|||||||>

CREATE TABLE `cb_twitter_posts` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `account_id` varchar(255) NOT NULL DEFAULT '0',
  `twitter_post` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_twitter_settings;<|||||||>

CREATE TABLE `cb_twitter_settings` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `account_name` varchar(255) DEFAULT NULL,
  `account_proxy` varchar(255) DEFAULT NULL,
  `api_key` varchar(255) DEFAULT NULL,
  `api_secret` varchar(255) DEFAULT NULL,
  `access_token` varchar(255) DEFAULT NULL,
  `access_token_secret` varchar(255) DEFAULT NULL,
  `bitly_username` varchar(255) DEFAULT NULL,
  `bitly_api_key` varchar(255) DEFAULT NULL,
  `tweet_frequency` varchar(255) NOT NULL DEFAULT '0',
  `image_ratio` varchar(255) NOT NULL DEFAULT '0',
  `last_tweet` varchar(255) NOT NULL DEFAULT '0',
  `tweet_number` varchar(255) NOT NULL DEFAULT '0',
  `tweet_by_models` varchar(255) NOT NULL DEFAULT '0',
  `select_twitter_traffic` varchar(255) NOT NULL DEFAULT '0',
  `custom_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;<|||||||>




DROP TABLE cb_users;<|||||||>

CREATE TABLE `cb_users` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_name` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `license` varchar(255) DEFAULT NULL,
  `login` varchar(100) NOT NULL DEFAULT '0',
  `login_time` varchar(100) NOT NULL DEFAULT '0',
  `login_ip` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_users VALUES("1","admin","ea08aa25c7d5036a077343c4fa2d85df","wgTP+FE8hjxsjH9KHhq3MCVijz0CdADQnhKfbKW1Uuc=","0","0","");<|||||||>



DROP TABLE cb_usessions;<|||||||>

CREATE TABLE `cb_usessions` (
  `entry_id` int(11) NOT NULL AUTO_INCREMENT,
  `session_id` varchar(100) DEFAULT NULL,
  `session_timeout` varchar(100) DEFAULT NULL,
  `session_status` varchar(100) DEFAULT NULL,
  `user_identification` varchar(100) DEFAULT NULL,
  `user_password` varchar(100) DEFAULT NULL,
  `session_type` varchar(100) DEFAULT NULL,
  `ip_address` varchar(100) DEFAULT NULL,
  `date_created` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`entry_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;<|||||||>

INSERT INTO cb_usessions VALUES("3","43848009105373259744b183f9c35120","1506124840","1","admin","5f4dcc3b5aa765d61d8327deb882cf99","1","70.80.118.240","1506114222");<|||||||>
INSERT INTO cb_usessions VALUES("4","855dcec9e2ee2ef77c5c8490c7cc0983","1506131462","1","admin","5f4dcc3b5aa765d61d8327deb882cf99","1","70.80.118.240","1506126699");<|||||||>
INSERT INTO cb_usessions VALUES("5","054138dbdc98d3c1abc8571b2c477515","1506213710","1","admin","5f4dcc3b5aa765d61d8327deb882cf99","1","70.80.118.240","1506182296");<|||||||>
INSERT INTO cb_usessions VALUES("6","0a53005e5fafae7d63d55c3d3a1c84a7","1506214169","1","admin","ea08aa25c7d5036a077343c4fa2d85df","1","70.80.118.240","1506210117");<|||||||>



