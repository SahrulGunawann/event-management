<?php


namespace Google\Service\DisplayVideo;

class ObaIcon extends \Google\Model
{
  
  public const POSITION_OBA_ICON_POSITION_UNSPECIFIED = 'OBA_ICON_POSITION_UNSPECIFIED';
  
  public const POSITION_OBA_ICON_POSITION_UPPER_RIGHT = 'OBA_ICON_POSITION_UPPER_RIGHT';
  
  public const POSITION_OBA_ICON_POSITION_UPPER_LEFT = 'OBA_ICON_POSITION_UPPER_LEFT';
  
  public const POSITION_OBA_ICON_POSITION_LOWER_RIGHT = 'OBA_ICON_POSITION_LOWER_RIGHT';
  
  public const POSITION_OBA_ICON_POSITION_LOWER_LEFT = 'OBA_ICON_POSITION_LOWER_LEFT';
  
  public $clickTrackingUrl;
  protected $dimensionsType = Dimensions::class;
  protected $dimensionsDataType = '';
  
  public $landingPageUrl;
  
  public $position;
  
  public $program;
  
  public $resourceMimeType;
  
  public $resourceUrl;
  
  public $viewTrackingUrl;

  
  public function setClickTrackingUrl($clickTrackingUrl)
  {
    $this->clickTrackingUrl = $clickTrackingUrl;
  }
  
  public function getClickTrackingUrl()
  {
    return $this->clickTrackingUrl;
  }
  
  public function setDimensions(Dimensions $dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setLandingPageUrl($landingPageUrl)
  {
    $this->landingPageUrl = $landingPageUrl;
  }
  
  public function getLandingPageUrl()
  {
    return $this->landingPageUrl;
  }
  
  public function setPosition($position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setProgram($program)
  {
    $this->program = $program;
  }
  
  public function getProgram()
  {
    return $this->program;
  }
  
  public function setResourceMimeType($resourceMimeType)
  {
    $this->resourceMimeType = $resourceMimeType;
  }
  
  public function getResourceMimeType()
  {
    return $this->resourceMimeType;
  }
  
  public function setResourceUrl($resourceUrl)
  {
    $this->resourceUrl = $resourceUrl;
  }
  
  public function getResourceUrl()
  {
    return $this->resourceUrl;
  }
  
  public function setViewTrackingUrl($viewTrackingUrl)
  {
    $this->viewTrackingUrl = $viewTrackingUrl;
  }
  
  public function getViewTrackingUrl()
  {
    return $this->viewTrackingUrl;
  }
}


class_alias(ObaIcon::class, 'Google_Service_DisplayVideo_ObaIcon');
