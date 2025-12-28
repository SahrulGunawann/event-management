<?php


namespace Google\Service\CloudDebugger;

class GerritSourceContext extends \Google\Model
{
  protected $aliasContextType = AliasContext::class;
  protected $aliasContextDataType = '';
  
  public $aliasName;
  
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
  
  public function setAliasName($aliasName)
  {
    $this->aliasName = $aliasName;
  }
  
  public function getAliasName()
  {
    return $this->aliasName;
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


class_alias(GerritSourceContext::class, 'Google_Service_CloudDebugger_GerritSourceContext');
