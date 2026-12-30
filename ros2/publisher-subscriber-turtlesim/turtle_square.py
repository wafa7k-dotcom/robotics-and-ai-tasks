import rclpy
from rclpy.node import Node
from geometry_msgs.msg import Twist
import math

class TurtleSquare(Node):
    def __init__(self):
        super().__init__('turtle_square')
        self.publisher_ = self.create_publisher(Twist, '/turtle1/cmd_vel', 10)
        self.state = 'forward'
        self.side_count = 0
        self.state_start_time = self.get_clock().now()
        self.forward_speed = 2.0
        self.forward_duration = 2.0
        self.turn_speed = math.pi / 2
        self.turn_duration = 1.0
        self.timer = self.create_timer(0.05, self.timer_callback)

    def timer_callback(self):
        if self.side_count >= 4:
            self.publisher_.publish(Twist())
            self.get_logger().info('Square completed.')
            self.timer.cancel()
            return

        now = self.get_clock().now()
        elapsed = (now - self.state_start_time).nanoseconds / 1e9
        msg = Twist()

        if self.state == 'forward':
            if elapsed < self.forward_duration:
                msg.linear.x = self.forward_speed
            else:
                self.state = 'turn'
                self.state_start_time = now
                return

        elif self.state == 'turn':
            if elapsed < self.turn_duration:
                msg.angular.z = self.turn_speed
            else:
                self.side_count += 1
                self.state = 'forward'
                self.state_start_time = now
                return

        self.publisher_.publish(msg)

def main(args=None):
    rclpy.init(args=args)
    node = TurtleSquare()
    rclpy.spin(node)
    node.destroy_node()
    rclpy.shutdown()

if __name__ == '__main__':
    main()
