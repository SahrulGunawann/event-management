<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeInt64 extends \Google\Model
{
  protected $encodingType = GoogleBigtableAdminV2TypeInt64Encoding::class;
  protected $encodingDataType = '';

  
  public function setEncoding(GoogleBigtableAdminV2TypeInt64Encoding $encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
}


class_alias(GoogleBigtableAdminV2TypeInt64::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeInt64');
