<?php


namespace Google\Service\Dataform;

class ColumnDescriptor extends \Google\Collection
{
  protected $collection_key = 'path';
  
  public $bigqueryPolicyTags;
  
  public $description;
  
  public $path;

  
  public function setBigqueryPolicyTags($bigqueryPolicyTags)
  {
    $this->bigqueryPolicyTags = $bigqueryPolicyTags;
  }
  
  public function getBigqueryPolicyTags()
  {
    return $this->bigqueryPolicyTags;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(ColumnDescriptor::class, 'Google_Service_Dataform_ColumnDescriptor');
