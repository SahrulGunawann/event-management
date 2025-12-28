<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptSpecAppBuilderDataLinkedResource extends \Google\Model
{
  
  public $displayName;
  
  public $name;
  
  public $type;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptSpecAppBuilderDataLinkedResource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptSpecAppBuilderDataLinkedResource');
