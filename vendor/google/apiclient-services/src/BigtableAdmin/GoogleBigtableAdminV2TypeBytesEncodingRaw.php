<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeBytesEncodingRaw extends \Google\Model
{
  
  public $escapeNulls;

  
  public function setEscapeNulls($escapeNulls)
  {
    $this->escapeNulls = $escapeNulls;
  }
  
  public function getEscapeNulls()
  {
    return $this->escapeNulls;
  }
}


class_alias(GoogleBigtableAdminV2TypeBytesEncodingRaw::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeBytesEncodingRaw');
