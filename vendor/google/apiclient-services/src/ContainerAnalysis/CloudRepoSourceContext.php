<?php


namespace Google\Service\ContainerAnalysis;

class CloudRepoSourceContext extends \Google\Model
{
  protected $aliasContextType = AliasContext::class;
  protected $aliasContextDataType = '';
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


class_alias(CloudRepoSourceContext::class, 'Google_Service_ContainerAnalysis_CloudRepoSourceContext');
