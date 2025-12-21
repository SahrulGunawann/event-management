<?php


namespace Google\Service\FirebaseCloudMessaging;

class LightSettings extends \Google\Model
{
  protected $colorType = Color::class;
  protected $colorDataType = '';
  
  public $lightOffDuration;
  
  public $lightOnDuration;

  
  public function setColor(Color $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setLightOffDuration($lightOffDuration)
  {
    $this->lightOffDuration = $lightOffDuration;
  }
  
  public function getLightOffDuration()
  {
    return $this->lightOffDuration;
  }
  
  public function setLightOnDuration($lightOnDuration)
  {
    $this->lightOnDuration = $lightOnDuration;
  }
  
  public function getLightOnDuration()
  {
    return $this->lightOnDuration;
  }
}


class_alias(LightSettings::class, 'Google_Service_FirebaseCloudMessaging_LightSettings');
