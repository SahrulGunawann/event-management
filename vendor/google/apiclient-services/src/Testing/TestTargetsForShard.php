<?php


namespace Google\Service\Testing;

class TestTargetsForShard extends \Google\Collection
{
  protected $collection_key = 'testTargets';
  
  public $testTargets;

  
  public function setTestTargets($testTargets)
  {
    $this->testTargets = $testTargets;
  }
  
  public function getTestTargets()
  {
    return $this->testTargets;
  }
}


class_alias(TestTargetsForShard::class, 'Google_Service_Testing_TestTargetsForShard');
