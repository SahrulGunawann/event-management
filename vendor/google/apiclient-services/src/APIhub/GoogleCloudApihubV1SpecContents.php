<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1SpecContents extends \Google\Model
{
  
  public $contents;
  
  public $mimeType;

  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
}


class_alias(GoogleCloudApihubV1SpecContents::class, 'Google_Service_APIhub_GoogleCloudApihubV1SpecContents');
