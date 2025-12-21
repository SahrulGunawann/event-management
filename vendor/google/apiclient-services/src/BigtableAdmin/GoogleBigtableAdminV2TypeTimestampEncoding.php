<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeTimestampEncoding extends \Google\Model
{
  protected $unixMicrosInt64Type = GoogleBigtableAdminV2TypeInt64Encoding::class;
  protected $unixMicrosInt64DataType = '';

  
  public function setUnixMicrosInt64(GoogleBigtableAdminV2TypeInt64Encoding $unixMicrosInt64)
  {
    $this->unixMicrosInt64 = $unixMicrosInt64;
  }
  
  public function getUnixMicrosInt64()
  {
    return $this->unixMicrosInt64;
  }
}


class_alias(GoogleBigtableAdminV2TypeTimestampEncoding::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeTimestampEncoding');
