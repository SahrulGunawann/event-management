<?php


namespace Google\Service\CloudDebugger;

class SourceContext extends \Google\Model
{
  protected $cloudRepoType = CloudRepoSourceContext::class;
  protected $cloudRepoDataType = '';
  protected $cloudWorkspaceType = CloudWorkspaceSourceContext::class;
  protected $cloudWorkspaceDataType = '';
  protected $gerritType = GerritSourceContext::class;
  protected $gerritDataType = '';
  protected $gitType = GitSourceContext::class;
  protected $gitDataType = '';

  
  public function setCloudRepo(CloudRepoSourceContext $cloudRepo)
  {
    $this->cloudRepo = $cloudRepo;
  }
  
  public function getCloudRepo()
  {
    return $this->cloudRepo;
  }
  
  public function setCloudWorkspace(CloudWorkspaceSourceContext $cloudWorkspace)
  {
    $this->cloudWorkspace = $cloudWorkspace;
  }
  
  public function getCloudWorkspace()
  {
    return $this->cloudWorkspace;
  }
  
  public function setGerrit(GerritSourceContext $gerrit)
  {
    $this->gerrit = $gerrit;
  }
  
  public function getGerrit()
  {
    return $this->gerrit;
  }
  
  public function setGit(GitSourceContext $git)
  {
    $this->git = $git;
  }
  
  public function getGit()
  {
    return $this->git;
  }
}


class_alias(SourceContext::class, 'Google_Service_CloudDebugger_SourceContext');
