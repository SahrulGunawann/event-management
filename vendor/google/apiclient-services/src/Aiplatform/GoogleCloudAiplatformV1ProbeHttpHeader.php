<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ProbeHttpHeader extends \Google\Model
{
  
  public $name;
  
  public $value;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudAiplatformV1ProbeHttpHeader::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ProbeHttpHeader');
