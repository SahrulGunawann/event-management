<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ActionInvalidDataPartition extends \Google\Model
{
  
  public const EXPECTED_STRUCTURE_PARTITION_STRUCTURE_UNSPECIFIED = 'PARTITION_STRUCTURE_UNSPECIFIED';
  
  public const EXPECTED_STRUCTURE_CONSISTENT_KEYS = 'CONSISTENT_KEYS';
  
  public const EXPECTED_STRUCTURE_HIVE_STYLE_KEYS = 'HIVE_STYLE_KEYS';
  
  public $expectedStructure;

  
  public function setExpectedStructure($expectedStructure)
  {
    $this->expectedStructure = $expectedStructure;
  }
  
  public function getExpectedStructure()
  {
    return $this->expectedStructure;
  }
}


class_alias(GoogleCloudDataplexV1ActionInvalidDataPartition::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ActionInvalidDataPartition');
