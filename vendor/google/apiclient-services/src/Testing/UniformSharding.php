<?php


namespace Google\Service\Testing;

class UniformSharding extends \Google\Model
{
  
  public $numShards;

  
  public function setNumShards($numShards)
  {
    $this->numShards = $numShards;
  }
  
  public function getNumShards()
  {
    return $this->numShards;
  }
}


class_alias(UniformSharding::class, 'Google_Service_Testing_UniformSharding');
