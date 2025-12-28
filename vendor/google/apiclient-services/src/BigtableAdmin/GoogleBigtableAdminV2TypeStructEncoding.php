<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeStructEncoding extends \Google\Model
{
  protected $delimitedBytesType = GoogleBigtableAdminV2TypeStructEncodingDelimitedBytes::class;
  protected $delimitedBytesDataType = '';
  protected $orderedCodeBytesType = GoogleBigtableAdminV2TypeStructEncodingOrderedCodeBytes::class;
  protected $orderedCodeBytesDataType = '';
  protected $singletonType = GoogleBigtableAdminV2TypeStructEncodingSingleton::class;
  protected $singletonDataType = '';

  
  public function setDelimitedBytes(GoogleBigtableAdminV2TypeStructEncodingDelimitedBytes $delimitedBytes)
  {
    $this->delimitedBytes = $delimitedBytes;
  }
  
  public function getDelimitedBytes()
  {
    return $this->delimitedBytes;
  }
  
  public function setOrderedCodeBytes(GoogleBigtableAdminV2TypeStructEncodingOrderedCodeBytes $orderedCodeBytes)
  {
    $this->orderedCodeBytes = $orderedCodeBytes;
  }
  
  public function getOrderedCodeBytes()
  {
    return $this->orderedCodeBytes;
  }
  
  public function setSingleton(GoogleBigtableAdminV2TypeStructEncodingSingleton $singleton)
  {
    $this->singleton = $singleton;
  }
  
  public function getSingleton()
  {
    return $this->singleton;
  }
}


class_alias(GoogleBigtableAdminV2TypeStructEncoding::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeStructEncoding');
