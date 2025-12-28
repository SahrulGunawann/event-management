<?php


namespace Google\Service\CloudBuild;

class PushFilter extends \Google\Model
{
  
  public $branch;
  
  public $invertRegex;
  
  public $tag;

  
  public function setBranch($branch)
  {
    $this->branch = $branch;
  }
  
  public function getBranch()
  {
    return $this->branch;
  }
  
  public function setInvertRegex($invertRegex)
  {
    $this->invertRegex = $invertRegex;
  }
  
  public function getInvertRegex()
  {
    return $this->invertRegex;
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


class_alias(PushFilter::class, 'Google_Service_CloudBuild_PushFilter');
