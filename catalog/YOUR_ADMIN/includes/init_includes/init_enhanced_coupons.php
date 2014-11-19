<?php
/**
 * @copyright Copyright 2014 PRO-Webs.net - PRO-Webs, Inc. Woodbine, GA
 * @use - Commercial License
 * All licenses are perpetual - they do not expire.
 * Extent - the extent of the license, in terms of how many sites / servers, applications or projects it can be used for.
 * Distribution permissions are covered - a license can either hosted only (no code distribution), allow distribution in 
 *   binary form only (applications) or allow distribution of both code and binaries. If you are the license holder and 
 *   are building for a 3rd party (your client), you need to be able to distribute the code (typically we call this a 
 *   developer or distributor license).
 * Commercial use is either allowed royalty free, under specific conditions or not allowed at all.
 * Source-code modifications (derivative works) - if you intend to perform changes on the source-code, make sure that 
 *   the license allows it. The license can optionally allow you to resell those modifications as part of a larger 
 *   work (redistribute derivative works). Note that this last option is only available for sublicensable licenses (covered above).
 * Support - Included support will be mentioned if provided. Note that the developer may still choose to 
 *   provide support for issues even if he is not legally bound to do so. 
 * @license https://zencart.codes/license.txt
 *
 */
  if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
  }   
 
 $module_constant = 'ENHANCED_COUPONS_VERSION';
 $module_installer_directory =  DIR_FS_ADMIN.'includes/installers/enhanced_coupons';
 $module_name = "Enhanced Coupons"; 

 
 //Just change the stuff above... Nothing down here should need to change
 if(defined('ENHANCED_COUPONS_VERSION')) 
     { 
        $current_version =  ENHANCED_COUPONS_VERSION; 
     } 
     else { 
        $current_version = "0.0.0"; 
        $db->Execute("INSERT INTO " . TABLE_CONFIGURATION_GROUP . " (configuration_group_title, configuration_group_description, sort_order, visible) VALUES ('".$module_name."', 'Set ".$module_name." Options', '1', '1');");
        $configuration_group_id = $db->Insert_ID();

        $db->Execute("UPDATE " . TABLE_CONFIGURATION_GROUP . " SET sort_order = " . $configuration_group_id . " WHERE configuration_group_id = " . $configuration_group_id . ";");

        $db->Execute("INSERT INTO " . TABLE_CONFIGURATION . " (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, last_modified, date_added, use_function, set_function) VALUES
                    ('Version', '".$module_constant."', '0.0.0', 'Version installed:', " . $configuration_group_id . ", 0, NOW(), NOW(), NULL, NULL);"); 
 }
    if($configuration_group_id == ''){
       $config = $db->Execute("SELECT configuration_group_id FROM ".TABLE_CONFIGURATION." WHERE configuration_key= '".$module_constant."'");
       $configuration_group_id = $config->fields['configuration_group_id'];
    }
  
 $installers = scandir($module_installer_directory, 1);
 
 $newest_version = $installers[0];
 $newest_version = substr($newest_version,0,-4);
 
 sort($installers);
 if(version_compare($newest_version, $current_version) > 0){
     foreach ($installers as $installer) {
         if(version_compare($newest_version, substr($installer,0,-4) ) >= 0 && version_compare($current_version, substr($installer,0,-4) ) < 0 ){
         include($module_installer_directory.'/'.$installer);
         $current_version = str_replace("_", ".", substr($installer,0,-4));
         $db->Execute("UPDATE " . TABLE_CONFIGURATION . " SET configuration_value = '".$current_version."' WHERE configuration_key = '".$module_constant."' LIMIT 1;");
         $messageStack->add("Installed ".$module_name." v".$current_version, 'success');
         }
     }     
 }

 