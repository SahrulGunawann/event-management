<?php


namespace Google\Service\Batch;

class AgentTaskLoggingOption extends \Google\Model
{
  
  public $labels;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(AgentTaskLoggingOption::class, 'Google_Service_Batch_AgentTaskLoggingOption');
