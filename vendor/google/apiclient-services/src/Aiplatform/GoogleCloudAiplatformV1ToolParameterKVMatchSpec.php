<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ToolParameterKVMatchSpec extends \Google\Model
{
  
  public $useStrictStringMatch;

  
  public function setUseStrictStringMatch($useStrictStringMatch)
  {
    $this->useStrictStringMatch = $useStrictStringMatch;
  }
  
  public function getUseStrictStringMatch()
  {
    return $this->useStrictStringMatch;
  }
}


class_alias(GoogleCloudAiplatformV1ToolParameterKVMatchSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ToolParameterKVMatchSpec');
