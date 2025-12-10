import http from "k6/http";
import { sleep } from "k6";

export const options = {
  stages: [
    { duration: "30s", target: 100 },
    { duration: "45s", target: 100 },
    { duration: "1m", target: 0 },
  ],
};

export default function () {
  http.get("http://localhost/toko_kelontong/Store_Management/login.php");
  sleep(1);
}
