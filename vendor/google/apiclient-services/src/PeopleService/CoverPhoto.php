<?php


namespace Google\Service\PeopleService;

class CoverPhoto extends \Google\Model
{
  
  public $default;
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $url;

  
  public function setDefault($default)
  {
    $this->default = $default;
  }
  
  public function getDefault()
  {
    return $this->default;
  }
  
  public function setMetadata(FieldMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(CoverPhoto::class, 'Google_Service_PeopleService_CoverPhoto');
