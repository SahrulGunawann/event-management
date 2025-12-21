<?php


namespace Google\Service\Dataform;

class Declaration extends \Google\Model
{
  protected $relationDescriptorType = RelationDescriptor::class;
  protected $relationDescriptorDataType = '';

  
  public function setRelationDescriptor(RelationDescriptor $relationDescriptor)
  {
    $this->relationDescriptor = $relationDescriptor;
  }
  
  public function getRelationDescriptor()
  {
    return $this->relationDescriptor;
  }
}


class_alias(Declaration::class, 'Google_Service_Dataform_Declaration');
