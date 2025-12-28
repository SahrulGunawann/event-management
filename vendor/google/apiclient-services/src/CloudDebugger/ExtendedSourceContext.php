<?php


namespace Google\Service\CloudDebugger;

class ExtendedSourceContext extends \Google\Model
{
  protected $contextType = SourceContext::class;
  protected $contextDataType = '';
  
  public $labels;

  
  public function setContext(SourceContext $context)
  {
    $this->context = $context;
  }
  
  public function getContext()
  {
    return $this->context;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(ExtendedSourceContext::class, 'Google_Service_CloudDebugger_ExtendedSourceContext');
