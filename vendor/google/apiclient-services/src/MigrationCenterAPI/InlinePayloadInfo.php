<?php


namespace Google\Service\MigrationCenterAPI;

class InlinePayloadInfo extends \Google\Collection
{
  protected $collection_key = 'payload';
  
  public $format;
  protected $payloadType = PayloadFile::class;
  protected $payloadDataType = 'array';

  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
}


class_alias(InlinePayloadInfo::class, 'Google_Service_MigrationCenterAPI_InlinePayloadInfo');
