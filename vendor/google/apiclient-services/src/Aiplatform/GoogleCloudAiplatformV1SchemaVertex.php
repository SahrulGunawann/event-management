<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaVertex extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1SchemaVertex::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaVertex');
