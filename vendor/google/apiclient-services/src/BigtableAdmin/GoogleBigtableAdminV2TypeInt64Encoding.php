<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeInt64Encoding extends \Google\Model
{
  protected $bigEndianBytesType = GoogleBigtableAdminV2TypeInt64EncodingBigEndianBytes::class;
  protected $bigEndianBytesDataType = '';
  protected $orderedCodeBytesType = GoogleBigtableAdminV2TypeInt64EncodingOrderedCodeBytes::class;
  protected $orderedCodeBytesDataType = '';

  
  public function setBigEndianBytes(GoogleBigtableAdminV2TypeInt64EncodingBigEndianBytes $bigEndianBytes)
  {
    $this->bigEndianBytes = $bigEndianBytes;
  }
  
  public function getBigEndianBytes()
  {
    return $this->bigEndianBytes;
  }
  
  public function setOrderedCodeBytes(GoogleBigtableAdminV2TypeInt64EncodingOrderedCodeBytes $orderedCodeBytes)
  {
    $this->orderedCodeBytes = $orderedCodeBytes;
  }
  
  public function getOrderedCodeBytes()
  {
    return $this->orderedCodeBytes;
  }
}


class_alias(GoogleBigtableAdminV2TypeInt64Encoding::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeInt64Encoding');
