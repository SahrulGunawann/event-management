<?php


namespace Google\Service\CloudTrace;

class Annotation extends \Google\Model
{
  protected $attributesType = Attributes::class;
  protected $attributesDataType = '';
  protected $descriptionType = TruncatableString::class;
  protected $descriptionDataType = '';

  
  public function setAttributes(Attributes $attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setDescription(TruncatableString $description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(Annotation::class, 'Google_Service_CloudTrace_Annotation');
