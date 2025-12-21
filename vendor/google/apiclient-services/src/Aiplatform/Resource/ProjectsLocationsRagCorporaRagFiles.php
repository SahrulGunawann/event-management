<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1ImportRagFilesRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListRagFilesResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1RagFile;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsRagCorporaRagFiles extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1RagFile::class);
  }
  
  public function import($parent, GoogleCloudAiplatformV1ImportRagFilesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('import', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listProjectsLocationsRagCorporaRagFiles($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListRagFilesResponse::class);
  }
}


class_alias(ProjectsLocationsRagCorporaRagFiles::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsRagCorporaRagFiles');
