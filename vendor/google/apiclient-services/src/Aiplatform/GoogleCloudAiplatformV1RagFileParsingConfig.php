<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagFileParsingConfig extends \Google\Model
{
  protected $layoutParserType = GoogleCloudAiplatformV1RagFileParsingConfigLayoutParser::class;
  protected $layoutParserDataType = '';
  protected $llmParserType = GoogleCloudAiplatformV1RagFileParsingConfigLlmParser::class;
  protected $llmParserDataType = '';

  
  public function setLayoutParser(GoogleCloudAiplatformV1RagFileParsingConfigLayoutParser $layoutParser)
  {
    $this->layoutParser = $layoutParser;
  }
  
  public function getLayoutParser()
  {
    return $this->layoutParser;
  }
  
  public function setLlmParser(GoogleCloudAiplatformV1RagFileParsingConfigLlmParser $llmParser)
  {
    $this->llmParser = $llmParser;
  }
  
  public function getLlmParser()
  {
    return $this->llmParser;
  }
}


class_alias(GoogleCloudAiplatformV1RagFileParsingConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagFileParsingConfig');
