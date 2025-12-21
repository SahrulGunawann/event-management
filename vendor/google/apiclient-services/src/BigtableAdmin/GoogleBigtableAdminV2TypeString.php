<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeString extends \Google\Model
{
  protected $encodingType = GoogleBigtableAdminV2TypeStringEncoding::class;
  protected $encodingDataType = '';

  
  public function setEncoding(GoogleBigtableAdminV2TypeStringEncoding $encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
}


class_alias(GoogleBigtableAdminV2TypeString::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeString');
