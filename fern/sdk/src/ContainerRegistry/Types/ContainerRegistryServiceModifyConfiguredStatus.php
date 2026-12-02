<?php

namespace Upcloud\ContainerRegistry\Types;

enum ContainerRegistryServiceModifyConfiguredStatus: string
{
    case Started = "started";
    case Stopped = "stopped";
}
