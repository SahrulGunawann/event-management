<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaExecuteTestCasesResponse extends \Google\Collection
{
  protected $collection_key = 'executeTestCaseResponses';
  protected $executeTestCaseResponsesType = GoogleCloudIntegrationsV1alphaExecuteTestCaseResponse::class;
  protected $executeTestCaseResponsesDataType = 'array';

  
  public function setExecuteTestCaseResponses($executeTestCaseResponses)
  {
    $this->executeTestCaseResponses = $executeTestCaseResponses;
  }
  
  public function getExecuteTestCaseResponses()
  {
    return $this->executeTestCaseResponses;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaExecuteTestCasesResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaExecuteTestCasesResponse');
