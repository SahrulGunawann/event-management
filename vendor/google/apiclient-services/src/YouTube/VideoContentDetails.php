<?php


namespace Google\Service\YouTube;

class VideoContentDetails extends \Google\Model
{
  public const CAPTION_true = 'true';
  public const CAPTION_false = 'false';
  
  public const DEFINITION_sd = 'sd';
  
  public const DEFINITION_hd = 'hd';
  public const PROJECTION_rectangular = 'rectangular';
  public const PROJECTION_value_360 = '360';
  
  public $caption;
  protected $contentRatingType = ContentRating::class;
  protected $contentRatingDataType = '';
  protected $countryRestrictionType = AccessPolicy::class;
  protected $countryRestrictionDataType = '';
  
  public $definition;
  
  public $dimension;
  
  public $duration;
  
  public $hasCustomThumbnail;
  
  public $licensedContent;
  
  public $projection;
  protected $regionRestrictionType = VideoContentDetailsRegionRestriction::class;
  protected $regionRestrictionDataType = '';

  
  public function setCaption($caption)
  {
    $this->caption = $caption;
  }
  
  public function getCaption()
  {
    return $this->caption;
  }
  
  public function setContentRating(ContentRating $contentRating)
  {
    $this->contentRating = $contentRating;
  }
  
  public function getContentRating()
  {
    return $this->contentRating;
  }
  
  public function setCountryRestriction(AccessPolicy $countryRestriction)
  {
    $this->countryRestriction = $countryRestriction;
  }
  
  public function getCountryRestriction()
  {
    return $this->countryRestriction;
  }
  
  public function setDefinition($definition)
  {
    $this->definition = $definition;
  }
  
  public function getDefinition()
  {
    return $this->definition;
  }
  
  public function setDimension($dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setHasCustomThumbnail($hasCustomThumbnail)
  {
    $this->hasCustomThumbnail = $hasCustomThumbnail;
  }
  
  public function getHasCustomThumbnail()
  {
    return $this->hasCustomThumbnail;
  }
  
  public function setLicensedContent($licensedContent)
  {
    $this->licensedContent = $licensedContent;
  }
  
  public function getLicensedContent()
  {
    return $this->licensedContent;
  }
  
  public function setProjection($projection)
  {
    $this->projection = $projection;
  }
  
  public function getProjection()
  {
    return $this->projection;
  }
  
  public function setRegionRestriction(VideoContentDetailsRegionRestriction $regionRestriction)
  {
    $this->regionRestriction = $regionRestriction;
  }
  
  public function getRegionRestriction()
  {
    return $this->regionRestriction;
  }
}


class_alias(VideoContentDetails::class, 'Google_Service_YouTube_VideoContentDetails');
