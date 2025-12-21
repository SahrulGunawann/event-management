<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaExecuteTestCaseRequest extends \Google\Model
{
  protected $inputParametersType = GoogleCloudIntegrationsV1alphaValueType::class;
  protected $inputParametersDataType = 'map';

  
  public function setInputParameters($inputParameters)
  {
    $this->inputParameters = $inputParameters;
  }
  
  public function getInputParameters()
  {
    return $this->inputParameters;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaExecuteTestCaseRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaExecuteTestCaseRequest');
