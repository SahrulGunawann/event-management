<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaUploadTestCaseResponse extends \Google\Model
{
  protected $testCaseType = GoogleCloudIntegrationsV1alphaTestCase::class;
  protected $testCaseDataType = '';

  
  public function setTestCase(GoogleCloudIntegrationsV1alphaTestCase $testCase)
  {
    $this->testCase = $testCase;
  }
  
  public function getTestCase()
  {
    return $this->testCase;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaUploadTestCaseResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaUploadTestCaseResponse');
