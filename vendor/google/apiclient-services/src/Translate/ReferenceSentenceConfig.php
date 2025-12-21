<?php


namespace Google\Service\Translate;

class ReferenceSentenceConfig extends \Google\Collection
{
  protected $collection_key = 'referenceSentencePairLists';
  protected $referenceSentencePairListsType = ReferenceSentencePairList::class;
  protected $referenceSentencePairListsDataType = 'array';
  
  public $sourceLanguageCode;
  
  public $targetLanguageCode;

  
  public function setReferenceSentencePairLists($referenceSentencePairLists)
  {
    $this->referenceSentencePairLists = $referenceSentencePairLists;
  }
  
  public function getReferenceSentencePairLists()
  {
    return $this->referenceSentencePairLists;
  }
  
  public function setSourceLanguageCode($sourceLanguageCode)
  {
    $this->sourceLanguageCode = $sourceLanguageCode;
  }
  
  public function getSourceLanguageCode()
  {
    return $this->sourceLanguageCode;
  }
  
  public function setTargetLanguageCode($targetLanguageCode)
  {
    $this->targetLanguageCode = $targetLanguageCode;
  }
  
  public function getTargetLanguageCode()
  {
    return $this->targetLanguageCode;
  }
}


class_alias(ReferenceSentenceConfig::class, 'Google_Service_Translate_ReferenceSentenceConfig');
