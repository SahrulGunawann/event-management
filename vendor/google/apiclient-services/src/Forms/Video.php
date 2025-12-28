<?php


namespace Google\Service\Forms;

class Video extends \Google\Model
{
  protected $propertiesType = MediaProperties::class;
  protected $propertiesDataType = '';
  
  public $youtubeUri;

  
  public function setProperties(MediaProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setYoutubeUri($youtubeUri)
  {
    $this->youtubeUri = $youtubeUri;
  }
  
  public function getYoutubeUri()
  {
    return $this->youtubeUri;
  }
}


class_alias(Video::class, 'Google_Service_Forms_Video');
