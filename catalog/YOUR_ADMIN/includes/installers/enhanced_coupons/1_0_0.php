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
$found_manufacturer_ids_column = false;
$tableFields = $db->metaColumns(TABLE_COUPONS);
      $columnName = strtoupper(manufacturer_ids);
      //loop to traverse tableFields result set
      foreach($tableFields as $key=>$value) 
      {    
          if($key == $columnName){
              $found_manufacturer_ids_column = true;
          }
      }
if($found_manufacturer_ids_column == false){
$db->Execute("ALTER TABLE ".TABLE_COUPONS." ADD manufacturer_ids VARCHAR(60);");
}