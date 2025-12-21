<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ApiView extends \Google\Model
{
  protected $mcpServerViewType = GoogleCloudApihubV1FlattenedApiVersionDeploymentView::class;
  protected $mcpServerViewDataType = '';
  protected $mcpToolViewType = GoogleCloudApihubV1FlattenedApiVersionOperationDeploymentView::class;
  protected $mcpToolViewDataType = '';

  
  public function setMcpServerView(GoogleCloudApihubV1FlattenedApiVersionDeploymentView $mcpServerView)
  {
    $this->mcpServerView = $mcpServerView;
  }
  
  public function getMcpServerView()
  {
    return $this->mcpServerView;
  }
  
  public function setMcpToolView(GoogleCloudApihubV1FlattenedApiVersionOperationDeploymentView $mcpToolView)
  {
    $this->mcpToolView = $mcpToolView;
  }
  
  public function getMcpToolView()
  {
    return $this->mcpToolView;
  }
}


class_alias(GoogleCloudApihubV1ApiView::class, 'Google_Service_APIhub_GoogleCloudApihubV1ApiView');
