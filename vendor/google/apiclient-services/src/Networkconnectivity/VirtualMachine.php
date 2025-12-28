<?php


namespace Google\Service\Networkconnectivity;

class VirtualMachine extends \Google\Collection
{
  protected $collection_key = 'tags';
  
  public $tags;

  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(VirtualMachine::class, 'Google_Service_Networkconnectivity_VirtualMachine');
