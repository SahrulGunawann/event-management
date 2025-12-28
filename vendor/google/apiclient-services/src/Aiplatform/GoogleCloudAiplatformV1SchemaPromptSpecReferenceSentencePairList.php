<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPromptSpecReferenceSentencePairList extends \Google\Collection
{
  protected $collection_key = 'referenceSentencePairs';
  protected $referenceSentencePairsType = GoogleCloudAiplatformV1SchemaPromptSpecReferenceSentencePair::class;
  protected $referenceSentencePairsDataType = 'array';

  
  public function setReferenceSentencePairs($referenceSentencePairs)
  {
    $this->referenceSentencePairs = $referenceSentencePairs;
  }
  
  public function getReferenceSentencePairs()
  {
    return $this->referenceSentencePairs;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPromptSpecReferenceSentencePairList::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPromptSpecReferenceSentencePairList');
