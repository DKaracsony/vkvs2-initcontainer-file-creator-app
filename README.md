# Init File App

## Popis aplikácie

Táto aplikácia pracuje so súborom vytvoreným pomocou InitContainer.

Pri štarte aplikácie InitContainer:
- vytvorí priečinok `/app/data`
- vytvorí súbor `message.txt`
- zapíše počiatočný text

Používateľ môže cez formulár pridávať ďalšie správy do súboru.

Dáta sa ukladajú do perzistentného Kubernetes úložiska.

---

## Build Docker image

```bash
docker build -t dawekka/exam-app:latest .
```

## Push image na DockerHub

```bash
docker push dawekka/exam-app:latest
```

## Nasadenie do Kubernetes

```bash
kubectl apply -f config/k8s/
```

## Kontrola komponentov

```bash
kubectl get all -n exam-david-karacsony

kubectl get pvc -n exam-david-karacsony

kubectl get configmap -n exam-david-karacsony
```

## Testovanie aplikácie

Aplikácia bude dostupná na:

```text
http://localhost:30082
```

Po otvorení stránky:
- sa zobrazí text vytvorený InitContainerom
- je možné ukladať nové správy
- správy zostanú uložené aj po reštarte podu

## Použité Kubernetes komponenty

- Namespace
- ConfigMap
- PersistentVolume
- PersistentVolumeClaim
- Deployment
- InitContainer
- Service typu NodePort