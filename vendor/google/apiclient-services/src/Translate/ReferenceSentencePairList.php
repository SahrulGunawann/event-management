<?php


namespace Google\Service\Translate;

class ReferenceSentencePairList extends \Google\Collection
{
  protected $collection_key = 'referenceSentencePairs';
  protected $referenceSentencePairsType = ReferenceSentencePair::class;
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


class_alias(ReferenceSentencePairList::class, 'Google_Service_Translate_ReferenceSentencePairList');
