<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaAnnotationSpecColor extends \Google\Model
{
  protected $colorType = GoogleTypeColor::class;
  protected $colorDataType = '';
  
  public $displayName;
  
  public $id;

  
  public function setColor(GoogleTypeColor $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaAnnotationSpecColor::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaAnnotationSpecColor');
