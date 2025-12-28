<?php


namespace Google\Service\ToolResults;

class ListTestCasesResponse extends \Google\Collection
{
  protected $collection_key = 'testCases';
  
  public $nextPageToken;
  protected $testCasesType = TestCase::class;
  protected $testCasesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTestCases($testCases)
  {
    $this->testCases = $testCases;
  }
  
  public function getTestCases()
  {
    return $this->testCases;
  }
}


class_alias(ListTestCasesResponse::class, 'Google_Service_ToolResults_ListTestCasesResponse');
