<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeInt64EncodingBigEndianBytes extends \Google\Model
{
  protected $bytesTypeType = GoogleBigtableAdminV2TypeBytes::class;
  protected $bytesTypeDataType = '';

  
  public function setBytesType(GoogleBigtableAdminV2TypeBytes $bytesType)
  {
    $this->bytesType = $bytesType;
  }
  
  public function getBytesType()
  {
    return $this->bytesType;
  }
}


class_alias(GoogleBigtableAdminV2TypeInt64EncodingBigEndianBytes::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeInt64EncodingBigEndianBytes');
