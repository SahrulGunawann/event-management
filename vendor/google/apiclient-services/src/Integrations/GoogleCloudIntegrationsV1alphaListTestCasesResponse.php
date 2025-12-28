<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListTestCasesResponse extends \Google\Collection
{
  protected $collection_key = 'testCases';
  
  public $nextPageToken;
  protected $testCasesType = GoogleCloudIntegrationsV1alphaTestCase::class;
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


class_alias(GoogleCloudIntegrationsV1alphaListTestCasesResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListTestCasesResponse');
