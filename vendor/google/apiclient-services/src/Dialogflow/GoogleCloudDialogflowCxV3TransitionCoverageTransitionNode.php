<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3TransitionCoverageTransitionNode extends \Google\Model
{
  protected $flowType = GoogleCloudDialogflowCxV3Flow::class;
  protected $flowDataType = '';
  protected $pageType = GoogleCloudDialogflowCxV3Page::class;
  protected $pageDataType = '';

  
  public function setFlow(GoogleCloudDialogflowCxV3Flow $flow)
  {
    $this->flow = $flow;
  }
  
  public function getFlow()
  {
    return $this->flow;
  }
  
  public function setPage(GoogleCloudDialogflowCxV3Page $page)
  {
    $this->page = $page;
  }
  
  public function getPage()
  {
    return $this->page;
  }
}


class_alias(GoogleCloudDialogflowCxV3TransitionCoverageTransitionNode::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3TransitionCoverageTransitionNode');
