<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1OpenApiSpecDetails extends \Google\Model
{
  
  public const FORMAT_FORMAT_UNSPECIFIED = 'FORMAT_UNSPECIFIED';
  
  public const FORMAT_OPEN_API_SPEC_2_0 = 'OPEN_API_SPEC_2_0';
  
  public const FORMAT_OPEN_API_SPEC_3_0 = 'OPEN_API_SPEC_3_0';
  
  public const FORMAT_OPEN_API_SPEC_3_1 = 'OPEN_API_SPEC_3_1';
  
  public $format;
  protected $ownerType = GoogleCloudApihubV1Owner::class;
  protected $ownerDataType = '';
  
  public $version;

  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setOwner(GoogleCloudApihubV1Owner $owner)
  {
    $this->owner = $owner;
  }
  
  public function getOwner()
  {
    return $this->owner;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudApihubV1OpenApiSpecDetails::class, 'Google_Service_APIhub_GoogleCloudApihubV1OpenApiSpecDetails');
