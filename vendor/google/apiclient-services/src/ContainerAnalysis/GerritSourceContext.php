<?php


namespace Google\Service\ContainerAnalysis;

class GerritSourceContext extends \Google\Model
{
  protected $aliasContextType = AliasContext::class;
  protected $aliasContextDataType = '';
  
  public $gerritProject;
  
  public $hostUri;
  
  public $revisionId;

  
  public function setAliasContext(AliasContext $aliasContext)
  {
    $this->aliasContext = $aliasContext;
  }
  
  public function getAliasContext()
  {
    return $this->aliasContext;
  }
  
  public function setGerritProject($gerritProject)
  {
    $this->gerritProject = $gerritProject;
  }
  
  public function getGerritProject()
  {
    return $this->gerritProject;
  }
  
  public function setHostUri($hostUri)
  {
    $this->hostUri = $hostUri;
  }
  
  public function getHostUri()
  {
    return $this->hostUri;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
}


class_alias(GerritSourceContext::class, 'Google_Service_ContainerAnalysis_GerritSourceContext');
