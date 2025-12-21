<?php


namespace Google\Service\ContainerAnalysis;

class SourceContext extends \Google\Model
{
  protected $cloudRepoType = CloudRepoSourceContext::class;
  protected $cloudRepoDataType = '';
  protected $gerritType = GerritSourceContext::class;
  protected $gerritDataType = '';
  protected $gitType = GitSourceContext::class;
  protected $gitDataType = '';
  
  public $labels;

  
  public function setCloudRepo(CloudRepoSourceContext $cloudRepo)
  {
    $this->cloudRepo = $cloudRepo;
  }
  
  public function getCloudRepo()
  {
    return $this->cloudRepo;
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
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(SourceContext::class, 'Google_Service_ContainerAnalysis_SourceContext');
