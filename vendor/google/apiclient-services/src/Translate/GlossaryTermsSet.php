<?php


namespace Google\Service\Translate;

class GlossaryTermsSet extends \Google\Collection
{
  protected $collection_key = 'terms';
  protected $termsType = GlossaryTerm::class;
  protected $termsDataType = 'array';

  
  public function setTerms($terms)
  {
    $this->terms = $terms;
  }
  
  public function getTerms()
  {
    return $this->terms;
  }
}


class_alias(GlossaryTermsSet::class, 'Google_Service_Translate_GlossaryTermsSet');
