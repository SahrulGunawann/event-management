<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeBytes extends \Google\Model
{
  protected $encodingType = GoogleBigtableAdminV2TypeBytesEncoding::class;
  protected $encodingDataType = '';

  
  public function setEncoding(GoogleBigtableAdminV2TypeBytesEncoding $encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
}


class_alias(GoogleBigtableAdminV2TypeBytes::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeBytes');
