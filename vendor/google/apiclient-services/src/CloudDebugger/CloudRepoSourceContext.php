<?php


namespace Google\Service\CloudDebugger;

class CloudRepoSourceContext extends \Google\Model
{
  protected $aliasContextType = AliasContext::class;
  protected $aliasContextDataType = '';
  
  public $aliasName;
  protected $repoIdType = RepoId::class;
  protected $repoIdDataType = '';
  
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
  
  public function setRepoId(RepoId $repoId)
  {
    $this->repoId = $repoId;
  }
  
  public function getRepoId()
  {
    return $this->repoId;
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


class_alias(CloudRepoSourceContext::class, 'Google_Service_CloudDebugger_CloudRepoSourceContext');
