# BlackCat Performance Engineering

Repo pro load/performance benchmarking, optimization toolchain. Napojeno na orchestrator/simulator/observability.

## CLI

```bash
php bin/perf-run                       # implicitní scénář z blackcat-simulator
php bin/perf-run custom-scenario.json  # vlastní scénář
```

Výstup obsahuje trvání běhu scénáře. V budoucnu přibude sběr metrik (`blackcat-observability`) a dashboards.

## Roadmap
Viz `docs/ROADMAP.md`.
