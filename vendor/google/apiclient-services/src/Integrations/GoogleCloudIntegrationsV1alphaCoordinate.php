<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCoordinate extends \Google\Model
{
  
  public $x;
  
  public $y;

  
  public function setX($x)
  {
    $this->x = $x;
  }
  
  public function getX()
  {
    return $this->x;
  }
  
  public function setY($y)
  {
    $this->y = $y;
  }
  
  public function getY()
  {
    return $this->y;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaCoordinate::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCoordinate');
