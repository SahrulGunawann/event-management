<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptSpecStructuredPrompt extends \Google\Collection
{
  protected $collection_key = 'predictionInputs';
  protected $appBuilderDataType = GoogleCloudAiplatformV1SchemaPromptSpecAppBuilderData::class;
  protected $appBuilderDataDataType = '';
  protected $contextType = GoogleCloudAiplatformV1Content::class;
  protected $contextDataType = '';
  protected $examplesType = GoogleCloudAiplatformV1SchemaPromptSpecPartList::class;
  protected $examplesDataType = 'array';
  
  public $infillPrefix;
  
  public $infillSuffix;
  
  public $inputPrefixes;
  
  public $outputPrefixes;
  protected $predictionInputsType = GoogleCloudAiplatformV1SchemaPromptSpecPartList::class;
  protected $predictionInputsDataType = 'array';
  protected $promptMessageType = GoogleCloudAiplatformV1SchemaPromptSpecPromptMessage::class;
  protected $promptMessageDataType = '';

  
  public function setAppBuilderData(GoogleCloudAiplatformV1SchemaPromptSpecAppBuilderData $appBuilderData)
  {
    $this->appBuilderData = $appBuilderData;
  }
  
  public function getAppBuilderData()
  {
    return $this->appBuilderData;
  }
  
  public function setContext(GoogleCloudAiplatformV1Content $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setExamples($examples)
  {
    $this->examples = $examples;
  }
  
  public function getExamples()
  {
    return $this->examples;
  }
  
  public function setInfillPrefix($infillPrefix)
  {
    $this->infillPrefix = $infillPrefix;
  }
  
  public function getInfillPrefix()
  {
    return $this->infillPrefix;
  }
  
  public function setInfillSuffix($infillSuffix)
  {
    $this->infillSuffix = $infillSuffix;
  }
  
  public function getInfillSuffix()
  {
    return $this->infillSuffix;
  }
  
  public function setInputPrefixes($inputPrefixes)
  {
    $this->inputPrefixes = $inputPrefixes;
  }
  
  public function getInputPrefixes()
  {
    return $this->inputPrefixes;
  }
  
  public function setOutputPrefixes($outputPrefixes)
  {
    $this->outputPrefixes = $outputPrefixes;
  }
  
  public function getOutputPrefixes()
  {
    return $this->outputPrefixes;
  }
  
  public function setPredictionInputs($predictionInputs)
  {
    $this->predictionInputs = $predictionInputs;
  }
  
  public function getPredictionInputs()
  {
    return $this->predictionInputs;
  }
  
  public function setPromptMessage(GoogleCloudAiplatformV1SchemaPromptSpecPromptMessage $promptMessage)
  {
    $this->promptMessage = $promptMessage;
  }
  
  public function getPromptMessage()
  {
    return $this->promptMessage;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptSpecStructuredPrompt::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptSpecStructuredPrompt');
