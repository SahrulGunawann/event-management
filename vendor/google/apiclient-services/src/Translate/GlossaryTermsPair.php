<?php


namespace Google\Service\Translate;

class GlossaryTermsPair extends \Google\Model
{
  protected $sourceTermType = GlossaryTerm::class;
  protected $sourceTermDataType = '';
  protected $targetTermType = GlossaryTerm::class;
  protected $targetTermDataType = '';

  
  public function setSourceTerm(GlossaryTerm $sourceTerm)
  {
    $this->sourceTerm = $sourceTerm;
  }
  
  public function getSourceTerm()
  {
    return $this->sourceTerm;
  }
  
  public function setTargetTerm(GlossaryTerm $targetTerm)
  {
    $this->targetTerm = $targetTerm;
  }
  
  public function getTargetTerm()
  {
    return $this->targetTerm;
  }
}


class_alias(GlossaryTermsPair::class, 'Google_Service_Translate_GlossaryTermsPair');
