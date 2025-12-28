<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeTimestamp extends \Google\Model
{
  protected $encodingType = GoogleBigtableAdminV2TypeTimestampEncoding::class;
  protected $encodingDataType = '';

  
  public function setEncoding(GoogleBigtableAdminV2TypeTimestampEncoding $encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
}


class_alias(GoogleBigtableAdminV2TypeTimestamp::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeTimestamp');
