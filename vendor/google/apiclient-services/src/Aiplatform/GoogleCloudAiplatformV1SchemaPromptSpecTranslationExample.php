<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptSpecTranslationExample extends \Google\Collection
{
  protected $collection_key = 'referenceSentencesFileInputs';
  protected $referenceSentencePairListsType = GoogleCloudAiplatformV1SchemaPromptSpecReferenceSentencePairList::class;
  protected $referenceSentencePairListsDataType = 'array';
  protected $referenceSentencesFileInputsType = GoogleCloudAiplatformV1SchemaPromptSpecTranslationSentenceFileInput::class;
  protected $referenceSentencesFileInputsDataType = 'array';

  
  public function setReferenceSentencePairLists($referenceSentencePairLists)
  {
    $this->referenceSentencePairLists = $referenceSentencePairLists;
  }
  
  public function getReferenceSentencePairLists()
  {
    return $this->referenceSentencePairLists;
  }
  
  public function setReferenceSentencesFileInputs($referenceSentencesFileInputs)
  {
    $this->referenceSentencesFileInputs = $referenceSentencesFileInputs;
  }
  
  public function getReferenceSentencesFileInputs()
  {
    return $this->referenceSentencesFileInputs;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptSpecTranslationExample::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptSpecTranslationExample');
