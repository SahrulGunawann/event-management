<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1AnnotationSpecSet extends \Google\Collection
{
  protected $collection_key = 'blockingResources';
  protected $annotationSpecsType = GoogleCloudDatalabelingV1beta1AnnotationSpec::class;
  protected $annotationSpecsDataType = 'array';
  
  public $blockingResources;
  
  public $description;
  
  public $displayName;
  
  public $name;

  
  public function setAnnotationSpecs($annotationSpecs)
  {
    $this->annotationSpecs = $annotationSpecs;
  }
  
  public function getAnnotationSpecs()
  {
    return $this->annotationSpecs;
  }
  
  public function setBlockingResources($blockingResources)
  {
    $this->blockingResources = $blockingResources;
  }
  
  public function getBlockingResources()
  {
    return $this->blockingResources;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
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
}


class_alias(GoogleCloudDatalabelingV1beta1AnnotationSpecSet::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1AnnotationSpecSet');
