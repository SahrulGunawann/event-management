<?php


namespace Google\Service\GKEOnPrem;

class VmwareVsphereTag extends \Google\Model
{
  
  public $category;
  
  public $tag;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(VmwareVsphereTag::class, 'Google_Service_GKEOnPrem_VmwareVsphereTag');
