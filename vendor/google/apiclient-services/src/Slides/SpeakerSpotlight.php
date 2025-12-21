<?php


namespace Google\Service\Slides;

class SpeakerSpotlight extends \Google\Model
{
  protected $speakerSpotlightPropertiesType = SpeakerSpotlightProperties::class;
  protected $speakerSpotlightPropertiesDataType = '';

  
  public function setSpeakerSpotlightProperties(SpeakerSpotlightProperties $speakerSpotlightProperties)
  {
    $this->speakerSpotlightProperties = $speakerSpotlightProperties;
  }
  
  public function getSpeakerSpotlightProperties()
  {
    return $this->speakerSpotlightProperties;
  }
}


class_alias(SpeakerSpotlight::class, 'Google_Service_Slides_SpeakerSpotlight');
