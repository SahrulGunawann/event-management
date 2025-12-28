<?php


namespace Google\Service\BigtableAdmin;

class GoogleBigtableAdminV2TypeStringEncoding extends \Google\Model
{
  protected $utf8BytesType = GoogleBigtableAdminV2TypeStringEncodingUtf8Bytes::class;
  protected $utf8BytesDataType = '';
  protected $utf8RawType = GoogleBigtableAdminV2TypeStringEncodingUtf8Raw::class;
  protected $utf8RawDataType = '';

  
  public function setUtf8Bytes(GoogleBigtableAdminV2TypeStringEncodingUtf8Bytes $utf8Bytes)
  {
    $this->utf8Bytes = $utf8Bytes;
  }
  
  public function getUtf8Bytes()
  {
    return $this->utf8Bytes;
  }
  
  public function setUtf8Raw(GoogleBigtableAdminV2TypeStringEncodingUtf8Raw $utf8Raw)
  {
    $this->utf8Raw = $utf8Raw;
  }
  
  public function getUtf8Raw()
  {
    return $this->utf8Raw;
  }
}


class_alias(GoogleBigtableAdminV2TypeStringEncoding::class, 'Google_Service_BigtableAdmin_GoogleBigtableAdminV2TypeStringEncoding');
