<?php


namespace Google\Service\Translate;

class AdaptiveMtTranslateRequest extends \Google\Collection
{
  protected $collection_key = 'content';
  
  public $content;
  
  public $dataset;
  protected $glossaryConfigType = GlossaryConfig::class;
  protected $glossaryConfigDataType = '';
  protected $referenceSentenceConfigType = ReferenceSentenceConfig::class;
  protected $referenceSentenceConfigDataType = '';

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setGlossaryConfig(GlossaryConfig $glossaryConfig)
  {
    $this->glossaryConfig = $glossaryConfig;
  }
  
  public function getGlossaryConfig()
  {
    return $this->glossaryConfig;
  }
  
  public function setReferenceSentenceConfig(ReferenceSentenceConfig $referenceSentenceConfig)
  {
    $this->referenceSentenceConfig = $referenceSentenceConfig;
  }
  
  public function getReferenceSentenceConfig()
  {
    return $this->referenceSentenceConfig;
  }
}


class_alias(AdaptiveMtTranslateRequest::class, 'Google_Service_Translate_AdaptiveMtTranslateRequest');
