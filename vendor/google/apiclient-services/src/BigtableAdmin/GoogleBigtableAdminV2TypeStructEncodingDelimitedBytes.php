<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeStructEncodingDelimitedBytes extends \Google\Model
{
  
  public $delimiter;

  
  public function setDelimiter($delimiter)
  {
    $this->delimiter = $delimiter;
  }
  
  public function getDelimiter()
  {
    return $this->delimiter;
  }
}


class_alias(GoogleBigtableAdminV2TypeStructEncodingDelimitedBytes::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeStructEncodingDelimitedBytes');
