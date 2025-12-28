<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReasoningEngineSpecSourceCodeSpec extends \Google\Model
{
  protected $developerConnectSourceType = GoogleCloudAiplatformV1ReasoningEngineSpecSourceCodeSpecDeveloperConnectSource::class;
  protected $developerConnectSourceDataType = '';
  protected $inlineSourceType = GoogleCloudAiplatformV1ReasoningEngineSpecSourceCodeSpecInlineSource::class;
  protected $inlineSourceDataType = '';
  protected $pythonSpecType = GoogleCloudAiplatformV1ReasoningEngineSpecSourceCodeSpecPythonSpec::class;
  protected $pythonSpecDataType = '';

  
  public function setDeveloperConnectSource(GoogleCloudAiplatformV1ReasoningEngineSpecSourceCodeSpecDeveloperConnectSource $developerConnectSource)
  {
    $this->developerConnectSource = $developerConnectSource;
  }
  
  public function getDeveloperConnectSource()
  {
    return $this->developerConnectSource;
  }
  
  public function setInlineSource(GoogleCloudAiplatformV1ReasoningEngineSpecSourceCodeSpecInlineSource $inlineSource)
  {
    $this->inlineSource = $inlineSource;
  }
  
  public function getInlineSource()
  {
    return $this->inlineSource;
  }
  
  public function setPythonSpec(GoogleCloudAiplatformV1ReasoningEngineSpecSourceCodeSpecPythonSpec $pythonSpec)
  {
    $this->pythonSpec = $pythonSpec;
  }
  
  public function getPythonSpec()
  {
    return $this->pythonSpec;
  }
}


class_alias(GoogleCloudAiplatformV1ReasoningEngineSpecSourceCodeSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReasoningEngineSpecSourceCodeSpec');
