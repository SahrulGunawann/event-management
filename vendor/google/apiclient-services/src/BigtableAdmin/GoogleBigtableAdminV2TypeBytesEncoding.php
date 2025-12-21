<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeBytesEncoding extends \Google\Model
{
  protected $rawType = GoogleBigtableAdminV2TypeBytesEncodingRaw::class;
  protected $rawDataType = '';

  
  public function setRaw(GoogleBigtableAdminV2TypeBytesEncodingRaw $raw)
  {
    $this->raw = $raw;
  }
  
  public function getRaw()
  {
    return $this->raw;
  }
}


class_alias(GoogleBigtableAdminV2TypeBytesEncoding::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeBytesEncoding');
